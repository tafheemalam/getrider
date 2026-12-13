import { useSite } from '../../hooks/useSiteContent'
import { whatsappLink } from '../../lib/links'
import { WhatsAppIcon } from '../ui/BrandIcons'

export default function FloatingWhatsApp() {
  const { site } = useSite()
  return (
    <a
      href={whatsappLink(site.whatsapp_number, site.whatsapp_message)}
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Book a rider on WhatsApp"
      className="group fixed bottom-5 right-5 z-40 flex items-center gap-2 rounded-full bg-whatsapp p-4 text-white shadow-xl shadow-whatsapp/30 transition hover:-translate-y-1 hover:bg-whatsapp-dark sm:bottom-8 sm:right-8"
    >
      <span className="absolute inset-0 -z-10 rounded-full bg-whatsapp opacity-60 motion-safe:animate-ping" aria-hidden="true" />
      <WhatsAppIcon className="h-7 w-7" />
      <span className="hidden max-w-0 overflow-hidden whitespace-nowrap font-semibold transition-all duration-300 group-hover:max-w-40 sm:inline">
        Book on WhatsApp
      </span>
    </a>
  )
}
