import { FileText, MapPin, Package, Phone, ShoppingBag, UtensilsCrossed } from 'lucide-react'
import RiderIllustration from '../components/RiderIllustration'
import { WhatsAppIcon } from '../components/ui/BrandIcons'
import { ButtonLink } from '../components/ui/Button'
import { useSite } from '../hooks/useSiteContent'
import { paragraphs, telLink, whatsappLink } from '../lib/links'

const CHIPS = [
  { icon: UtensilsCrossed, label: 'Food', className: 'left-0 top-10 sm:-left-4' },
  { icon: FileText, label: 'Documents', className: 'right-0 top-0 sm:-right-2' },
  { icon: Package, label: 'Parcels', className: 'bottom-16 right-0 sm:-right-4' },
]

export default function Hero() {
  const { site, sections, services } = useSite()
  const hero = sections.hero || {}

  return (
    <section id="home" aria-labelledby="hero-heading" className="relative overflow-hidden bg-brand-900 pt-28 pb-20 sm:pt-32 lg:pt-36 lg:pb-28">
      {/* background decoration */}
      <div className="pointer-events-none absolute inset-0" aria-hidden="true">
        <div className="absolute -right-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-brand-600/40 blur-3xl" />
        <div className="absolute -bottom-48 -left-32 h-[28rem] w-[28rem] rounded-full bg-accent-500/20 blur-3xl" />
        <div className="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.08)_1px,transparent_1px)] [background-size:28px_28px]" />
      </div>

      <div className="relative mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div className="text-center lg:text-left">
          {hero.eyebrow && (
            <p className="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white backdrop-blur">
              <MapPin className="h-4 w-4 text-accent-400" aria-hidden="true" />
              {hero.eyebrow}
            </p>
          )}
          <h1 id="hero-heading" className="text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-6xl">
            {hero.heading}
          </h1>
          {paragraphs(hero.content).map((p, i) => (
            <p key={i} className="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-slate-300 lg:mx-0">
              {p}
            </p>
          ))}

          <div className="mt-9 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
            <ButtonLink href={whatsappLink(site.whatsapp_number, site.whatsapp_message)} external variant="whatsapp" size="lg">
              <WhatsAppIcon className="h-5 w-5" />
              {hero.primary_button_label || 'Book a Rider'}
            </ButtonLink>
            <ButtonLink href={telLink(site.phone_link)} variant="outline-light" size="lg">
              <Phone className="h-5 w-5" aria-hidden="true" />
              {hero.secondary_button_label || 'Call Now'}
              <span className="font-medium text-white/70">· {site.phone}</span>
            </ButtonLink>
          </div>

          {services.length > 0 && (
            <ul className="mt-10 flex flex-wrap justify-center gap-2 lg:justify-start" aria-label="What we deliver">
              {services.slice(0, 6).map((service) => (
                <li key={service.id} className="rounded-full bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-300 ring-1 ring-white/10">
                  {service.title}
                </li>
              ))}
            </ul>
          )}
        </div>

        <div className="relative mx-auto w-full max-w-xl">
          {hero.image ? (
            <div className="relative overflow-hidden rounded-[2rem] shadow-2xl ring-1 ring-white/10">
              <img
                src={hero.image}
                alt={hero.image_alt || 'GetRider delivery rider in Karachi'}
                className="aspect-[5/4] w-full object-cover"
                width="640"
                height="512"
                fetchPriority="high"
              />
            </div>
          ) : (
            <RiderIllustration className="w-full drop-shadow-2xl" title={hero.image_alt || 'GetRider delivery rider on a scooter'} />
          )}

          {CHIPS.map(({ icon: ChipIcon, label, className }, i) => (
            <div
              key={label}
              className={`absolute hidden items-center gap-2 rounded-2xl bg-white px-4 py-3 text-sm font-bold text-brand-900 shadow-xl sm:flex motion-safe:animate-float ${className}`}
              style={{ animationDelay: `${i * 1.2}s` }}
              aria-hidden="true"
            >
              <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-100 text-accent-600">
                <ChipIcon className="h-4 w-4" />
              </span>
              {label}
            </div>
          ))}
          <div className="absolute bottom-0 left-4 hidden items-center gap-2 rounded-2xl bg-white px-4 py-3 text-sm font-bold text-brand-900 shadow-xl sm:flex" aria-hidden="true">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
              <ShoppingBag className="h-4 w-4" />
            </span>
            Shopping &amp; more
          </div>
        </div>
      </div>
    </section>
  )
}
