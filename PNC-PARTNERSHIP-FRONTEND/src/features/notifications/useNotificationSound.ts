/**
 * Notification sound composable that uses the Web Audio API to generate
 * notification tones — no external audio files required.
 *
 * Different notification types have distinct sounds:
 * - partner_registered → cheerful ascending chime
 * - agreement_expiring → gentle two-tone reminder
 * - agreement_expired  → slightly more urgent descending tone
 */

export type SoundType =
  | 'partner_registered'
  | 'agreement_expiring'
  | 'agreement_expired'

/**
 * Determine which sound variant to use based on the notification type.
 */
function soundTypeFor(notifType: string): SoundType {
  const valid: SoundType[] = [
    'partner_registered',
    'agreement_expiring',
    'agreement_expired',
  ]
  return valid.includes(notifType as SoundType)
    ? (notifType as SoundType)
    : 'partner_registered'
}

/**
 * Internal debounce: prevents multiple sounds from playing within a short window.
 * When multiple notifications arrive at once (e.g., agreement scan), only the
 * first sound plays — subsequent sounds within 800ms are skipped.
 */
let _lastSoundTime = 0

/**
 * Play a notification sound using the Web Audio API.
 *
 * @param notifType - The notification type to determine which sound to play.
 * @param volume    - Volume level from 0 to 1 (default 0.15 — subtle).
 */
export function playNotificationSound(
  notifType: string,
  volume = 0.15,
): void {
  // Bail if the user has disabled sounds (checked via localStorage)
  if (localStorage.getItem('notification_sound_enabled') === 'false') return

  // Debounce: skip if a sound was played within the last 800ms
  const now = Date.now()
  if (now - _lastSoundTime < 800) return
  _lastSoundTime = now

  try {
    const ctx = new AudioContext()
    const type = soundTypeFor(notifType)

    switch (type) {
      case 'partner_registered':
        playAscendingChime(ctx, volume)
        break
      case 'agreement_expiring':
        playTwoToneReminder(ctx, volume)
        break
      case 'agreement_expired':
        playDescendingTone(ctx, volume)
        break
    }

    // Auto-close the AudioContext after the sound finishes
    setTimeout(() => {
      ctx.close().catch(() => {})
    }, 800)
  } catch {
    // Web Audio API unavailable — silently ignore
  }
}

// ─── Private sound generators ─────────────────────────────

function playAscendingChime(ctx: AudioContext, vol: number): void {
  const now = ctx.currentTime

  // First tone (C5)
  playTone(ctx, 523.25, vol, now, 0.12)
  // Second tone (E5) — slightly overlapping
  playTone(ctx, 659.25, vol, now + 0.08, 0.12)
  // Third tone (G5) — slightly overlapping
  playTone(ctx, 783.99, vol * 0.9, now + 0.16, 0.2)
}

function playTwoToneReminder(ctx: AudioContext, vol: number): void {
  const now = ctx.currentTime

  // Two alternating tones (E5, D5)
  playTone(ctx, 659.25, vol, now, 0.15)
  playTone(ctx, 587.33, vol, now + 0.18, 0.2)
}

function playDescendingTone(ctx: AudioContext, vol: number): void {
  const now = ctx.currentTime

  // Descending three tones (C5, A4, E4)
  playTone(ctx, 523.25, vol, now, 0.12)
  playTone(ctx, 440, vol, now + 0.1, 0.12)
  playTone(ctx, 329.63, vol * 0.85, now + 0.2, 0.25)
}

function playTone(
  ctx: AudioContext,
  frequency: number,
  volume: number,
  startTime: number,
  duration: number,
  waveform: OscillatorType = 'sine',
): void {
  const osc = ctx.createOscillator()
  const gain = ctx.createGain()

  osc.type = waveform
  osc.frequency.setValueAtTime(frequency, startTime)

  // Envelope: attack
  gain.gain.setValueAtTime(0, startTime)
  gain.gain.linearRampToValueAtTime(volume, startTime + 0.008)
  // Envelope: sustain
  gain.gain.setValueAtTime(volume, startTime + duration - 0.04)
  // Envelope: release
  gain.gain.linearRampToValueAtTime(0, startTime + duration)

  osc.connect(gain)
  gain.connect(ctx.destination)

  osc.start(startTime)
  osc.stop(startTime + duration)
}

/**
 * Toggle the notification sound preference (persisted in localStorage).
 *
 * @returns The new state (true = sounds enabled).
 */
export function toggleNotificationSound(): boolean {
  const current = localStorage.getItem('notification_sound_enabled')
  const next = current === 'false' ? 'true' : 'false'
  localStorage.setItem('notification_sound_enabled', next)
  return next === 'true'
}

/**
 * Check whether notification sounds are currently enabled.
 */
export function isNotificationSoundEnabled(): boolean {
  return localStorage.getItem('notification_sound_enabled') !== 'false'
}
