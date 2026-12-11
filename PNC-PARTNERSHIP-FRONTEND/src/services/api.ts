import axios, { type AxiosInstance, type AxiosResponse, type InternalAxiosRequestConfig } from "axios";
import type { ApiError } from "./types";

const configuredBaseURL = (import.meta.env.VITE_API_BASE_URL as string | undefined) || "http://backendgroup7.pnc.local";
export const API_ORIGIN = configuredBaseURL.replace(/\/api\/?$/, "").replace(/\/$/, "");
export const API_URL = `${API_ORIGIN}/api`;

const apiClient: AxiosInstance = axios.create({
  baseURL: API_ORIGIN,
  withCredentials: true,
});

// Request interceptor — attach Bearer token if available
apiClient.interceptors.request.use(
  (config: InternalAxiosRequestConfig) => {
    if (config.url?.startsWith("/") && !config.url.startsWith("/api/")) {
      config.url = `/api${config.url}`;
    }

    const token = localStorage.getItem("auth_token");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error),
);

// Response interceptor — handle 401 Unauthorized globally
apiClient.interceptors.response.use(
  (response: AxiosResponse) => response,
  (error) => {
    if (error.response) {
      const apiError: ApiError = {
        message: error.response.data?.message || "An unexpected error occurred",
        status: error.response.status,
        data: error.response.data,
      };

      if (error.response.status === 401) {
        // Don't hard-redirect on login endpoint — let the caller handle the error
        if (error.config?.url?.includes("/login")) {
          return Promise.reject(apiError);
        }
        localStorage.removeItem("auth_token");
        localStorage.removeItem("auth_user");
        window.location.href = "/login?session=expired";
      }

      return Promise.reject(apiError);
    }

    return Promise.reject({
      message: "Network error. Please check your connection.",
      status: 0,
    } as ApiError);
  },
);

export default apiClient;
