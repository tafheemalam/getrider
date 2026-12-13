/** WhatsApp click-to-chat link with an optional pre-filled message. */
export function whatsappLink(number, message) {
  const digits = String(number || '').replace(/\D/g, '')
  const base = `https://wa.me/${digits}`
  return message ? `${base}?text=${encodeURIComponent(message)}` : base
}

/** tel: link from an E.164 number, e.g. +923123333949. */
export function telLink(e164) {
  return `tel:${String(e164 || '').replace(/[^\d+]/g, '')}`
}

/** Split admin-entered text into paragraphs (blank line = new paragraph). */
export function paragraphs(text) {
  return String(text || '')
    .split(/\n\s*\n/)
    .map((p) => p.trim())
    .filter(Boolean)
}
