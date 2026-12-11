import { ref, onUnmounted } from "vue";
import { useAppStore } from "../stores/app";
import { API_URL } from "./api";

type EventHandler = (data: any) => void;

interface RealtimeOptions {
  url?: string;
  enabled?: boolean;
  pollInterval?: number;
}

class RealtimeService {
  private eventSource: EventSource | null = null;
  private pollingTimer: ReturnType<typeof setInterval> | null = null;
  private handlers = new Map<string, Set<EventHandler>>();
  private options: Required<RealtimeOptions>;
  private reconnectAttempts = 0;
  private maxReconnectAttempts = 5;
  private useSSE = typeof EventSource !== "undefined" && !!(window as any).EventSource;
  private destroyed = false;

  constructor(options: RealtimeOptions = {}) {
    // Use the same API origin for SSE, pointing to /api/events
    const sseUrl = `${API_URL.replace(/\/+$/, "")}/events`;
    this.options = {
      url: sseUrl,
      enabled: false,
      pollInterval: 30000,
      ...options,
    };

    if (this.options.enabled) {
      this.connect();
    }
  }

  connect(): void {
    if (this.destroyed) return;

    if (this.useSSE) {
      this.connectSSE();
    } else {
      this.startPolling();
    }
  }

  private connectSSE(): void {
    try {
      const token = localStorage.getItem("auth_token");
      this.eventSource = new EventSource(
        `${this.options.url}?token=${encodeURIComponent(token || "")}`,
      );

      this.eventSource.onopen = () => {
        this.reconnectAttempts = 0;
      };

      this.eventSource.onmessage = (event) => {
        try {
          const payload = JSON.parse(event.data);
          this.dispatch(payload.event || "message", payload.data);
        } catch {
          // ignore parse errors
        }
      };

      this.eventSource.addEventListener("partner-created", (e) =>
        this.handleEvent(e, "partner:created"),
      );
      this.eventSource.addEventListener("partner-updated", (e) =>
        this.handleEvent(e, "partner:updated"),
      );
      this.eventSource.addEventListener("partner-deleted", (e) =>
        this.handleEvent(e, "partner:deleted"),
      );
      this.eventSource.addEventListener("agreement-created", (e) =>
        this.handleEvent(e, "agreement:created"),
      );
      this.eventSource.addEventListener("agreement-updated", (e) =>
        this.handleEvent(e, "agreement:updated"),
      );
      this.eventSource.addEventListener("agreement-deleted", (e) =>
        this.handleEvent(e, "agreement:deleted"),
      );
      this.eventSource.addEventListener("contact-created", (e) =>
        this.handleEvent(e, "contact:created"),
      );
      this.eventSource.addEventListener("contact-updated", (e) =>
        this.handleEvent(e, "contact:updated"),
      );
      this.eventSource.addEventListener("contact-deleted", (e) =>
        this.handleEvent(e, "contact:deleted"),
      );

      this.eventSource.onerror = () => {
        this.cleanupSSE();
        if (this.reconnectAttempts < this.maxReconnectAttempts) {
          this.reconnectAttempts++;
          setTimeout(() => this.connectSSE(), 2000 * this.reconnectAttempts);
        } else {
          this.startPolling();
        }
      };
    } catch {
      this.startPolling();
    }
  }

  private handleEvent(e: MessageEvent, eventName: string): void {
    try {
      const data = JSON.parse(e.data);
      this.dispatch(eventName, data);
    } catch {
      // ignore parse errors
    }
  }

  private startPolling(): void {
    if (this.pollingTimer) return;
    this.pollingTimer = setInterval(() => {
      this.dispatch("poll", { timestamp: Date.now() });
    }, this.options.pollInterval);
  }

  private dispatch(event: string, data: any): void {
    const handlers = this.handlers.get(event);
    if (handlers) {
      handlers.forEach((fn) => fn(data));
    }
  }

  on(event: string, handler: EventHandler): () => void {
    if (!this.handlers.has(event)) {
      this.handlers.set(event, new Set());
    }
    this.handlers.get(event)!.add(handler);
    return () => this.off(event, handler);
  }

  off(event: string, handler: EventHandler): void {
    this.handlers.get(event)?.delete(handler);
  }

  private cleanupSSE(): void {
    if (this.eventSource) {
      this.eventSource.close();
      this.eventSource = null;
    }
  }

  private cleanupPolling(): void {
    if (this.pollingTimer) {
      clearInterval(this.pollingTimer);
      this.pollingTimer = null;
    }
  }

  destroy(): void {
    this.destroyed = true;
    this.cleanupSSE();
    this.cleanupPolling();
    this.handlers.clear();
  }
}

let instance: RealtimeService | null = null;

export function createRealtime(options?: RealtimeOptions): RealtimeService {
  if (!instance) {
    instance = new RealtimeService(options);
  }
  return instance;
}

export function useRealtimeEvent(event: string, handler: EventHandler): void {
  const rt = createRealtime();
  const cleanup = rt.on(event, handler);
  onUnmounted(cleanup);
}

export function destroyRealtime(): void {
  if (instance) {
    instance.destroy();
    instance = null;
  }
}

export default RealtimeService;
