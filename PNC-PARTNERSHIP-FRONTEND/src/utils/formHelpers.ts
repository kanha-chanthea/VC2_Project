/**
 * Converts a date string to the format expected by <input type="date"> (YYYY-MM-DD).
 * Handles ISO date strings (e.g. "2026-01-15T00:00:00Z") and plain date strings.
 */
export function toDateInput(date: string | undefined): string {
  if (!date) return '';
  if (/^\d{4}-\d{2}-\d{2}$/.test(date)) return date;
  const d = date.split('T')[0];
  return d || '';
}

/**
 * Validates a basic email address format.
 */
export function isValidEmail(email: string): boolean {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

/**
 * Validates a single phone number (7-20 digits with allowed separators).
 */
export function isValidPhone(phone: string): boolean {
  return /^[\d\s\-+()]{7,20}$/.test(phone);
}

/**
 * Validates all phone numbers in an array at least one non-empty entry required.
 */
export function isValidPhoneArray(phones: string[]): boolean {
  if (!phones.length) return false;
  return phones.every((p) => /^[\d\s\-+()]{7,20}$/.test(p));
}

/**
 * Validates a URL starts with http:// or https://
 */
export function isValidUrl(url: string): boolean {
  return /^https?:\/\/.+/.test(url);
}

/**
 * Generates a field class string for form inputs based on validation state.
 */
export function fieldClass(
  field: string,
  errors: Record<string, string>,
  touched: Record<string, boolean>,
  base?: string,
): string {
  const defaults = 'appearance-none w-full border rounded-xl px-4 py-2.5 text-sm bg-white placeholder:text-slate-400 outline-none transition-all duration-200';
  const cls = base || defaults;
  if (errors[field] && touched[field]) {
    return `${cls} border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-200`;
  }
  return `${cls} border-slate-200 hover:border-slate-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20`;
}
