import { Phone } from 'lucide-react'
import { WhatsAppIcon } from '../components/ui/BrandIcons'
import { ButtonLink } from '../components/ui/Button'
import Reveal from '../components/ui/Reveal'
import { useSite } from '../hooks/useSiteContent'
import { paragraphs, telLink, whatsappLink } from '../lib/links'

export default function CallToAction() {
  const { site, sections } = useSite()
  const cta = sections.cta
  if (!cta?.is_active) return null

  return (
    <section aria-labelledby="cta-heading" className="px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
      <Reveal className="relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-accent-500 via-accent-500 to-accent-600 px-6 py-14 text-center shadow-2xl shadow-accent-500/30 sm:px-12 lg:py-20">
        <div className="pointer-events-none absolute inset-0" aria-hidden="true">
          <div className="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/15" />
          <div className="absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-brand-900/15" />
        </div>
        <div className="relative">
          {cta.eyebrow && <p className="mb-3 text-sm font-bold uppercase tracking-[0.14em] text-white/80">{cta.eyebrow}</p>}
          <h2 id="cta-heading" className="mx-auto max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">
            {cta.heading}
          </h2>
          {paragraphs(cta.content).map((p, i) => (
            <p key={i} className="mx-auto mt-5 max-w-2xl text-lg text-white/90">{p}</p>
          ))}
          <div className="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
            <ButtonLink href={whatsappLink(site.whatsapp_number, site.whatsapp_message)} external variant="primary" size="lg">
              <WhatsAppIcon className="h-5 w-5 text-whatsapp" />
              {cta.primary_button_label || 'Book a Rider on WhatsApp'}
            </ButtonLink>
            <ButtonLink href={telLink(site.phone_link)} variant="light" size="lg">
              <Phone className="h-5 w-5" aria-hidden="true" />
              {cta.secondary_button_label || `Call ${site.phone}`}
            </ButtonLink>
          </div>
        </div>
      </Reveal>
    </section>
  )
}
