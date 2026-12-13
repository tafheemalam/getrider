import { Mail, MapPin, Phone } from 'lucide-react'
import { useSite } from '../../hooks/useSiteContent'
import { telLink, whatsappLink } from '../../lib/links'
import { NAV_ITEMS } from '../../lib/navigation'
import { SOCIAL_LABELS, SocialIcon, WhatsAppIcon } from '../ui/BrandIcons'
import Logo from '../ui/Logo'

export default function Footer() {
  const { site, footer, services } = useSite()
  const social = Object.entries(site.social || {})

  return (
    <footer className="bg-brand-950 text-slate-300">
      <div className="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
        <div className="lg:col-span-4">
          <Logo light />
          {footer.description && <p className="mt-5 max-w-sm leading-relaxed text-slate-400">{footer.description}</p>}
          <div className="mt-6 flex flex-wrap gap-3">
            <a
              href={whatsappLink(site.whatsapp_number, site.whatsapp_message)}
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Chat on WhatsApp"
              className="flex h-10 w-10 items-center justify-center rounded-full bg-whatsapp text-white transition hover:-translate-y-0.5"
            >
              <WhatsAppIcon className="h-5 w-5" />
            </a>
            {social.map(([network, url]) => (
              <a
                key={network}
                href={url}
                target="_blank"
                rel="noopener noreferrer"
                aria-label={SOCIAL_LABELS[network] || network}
                className="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:-translate-y-0.5 hover:bg-accent-500"
              >
                <SocialIcon network={network} className="h-4.5 w-4.5" />
              </a>
            ))}
          </div>
        </div>

        <nav className="lg:col-span-2" aria-label="Footer">
          <h3 className="text-sm font-bold uppercase tracking-wider text-white">Quick Links</h3>
          <ul className="mt-5 space-y-3">
            {NAV_ITEMS.map((item) => (
              <li key={item.id}>
                <a href={`#${item.id}`} className="transition hover:text-accent-400">{item.label}</a>
              </li>
            ))}
          </ul>
        </nav>

        <div className="lg:col-span-3">
          <h3 className="text-sm font-bold uppercase tracking-wider text-white">Our Services</h3>
          <ul className="mt-5 space-y-3">
            {services.map((service) => (
              <li key={service.id}>
                <a href="#services" className="transition hover:text-accent-400">{service.title}</a>
              </li>
            ))}
          </ul>
        </div>

        <div className="lg:col-span-3">
          <h3 className="text-sm font-bold uppercase tracking-wider text-white">Contact</h3>
          <ul className="mt-5 space-y-4">
            <li>
              <a href={telLink(footer.phone_link)} className="flex items-start gap-3 transition hover:text-accent-400">
                <Phone className="mt-0.5 h-5 w-5 shrink-0 text-accent-500" aria-hidden="true" /> {footer.phone}
              </a>
            </li>
            <li>
              <a href={whatsappLink(site.whatsapp_number, site.whatsapp_message)} target="_blank" rel="noopener noreferrer" className="flex items-start gap-3 transition hover:text-accent-400">
                <WhatsAppIcon className="mt-0.5 h-5 w-5 shrink-0 text-whatsapp" /> WhatsApp us
              </a>
            </li>
            {footer.email && (
              <li>
                <a href={`mailto:${footer.email}`} className="flex items-start gap-3 break-all transition hover:text-accent-400">
                  <Mail className="mt-0.5 h-5 w-5 shrink-0 text-accent-500" aria-hidden="true" /> {footer.email}
                </a>
              </li>
            )}
            <li className="flex items-start gap-3">
              <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-accent-500" aria-hidden="true" />
              <address className="not-italic">{footer.address}</address>
            </li>
          </ul>
        </div>
      </div>
      <div className="border-t border-white/10">
        <p className="mx-auto max-w-7xl px-4 py-6 text-center text-sm text-slate-500 sm:px-6 lg:px-8">{footer.copyright}</p>
      </div>
    </footer>
  )
}
