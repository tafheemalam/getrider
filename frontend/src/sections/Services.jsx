import { ArrowRight, Check, X } from 'lucide-react'
import { useEffect, useRef, useState } from 'react'
import { WhatsAppIcon } from '../components/ui/BrandIcons'
import Button, { ButtonLink } from '../components/ui/Button'
import Icon from '../components/ui/Icon'
import Reveal from '../components/ui/Reveal'
import SectionHeading from '../components/ui/SectionHeading'
import { useSite } from '../hooks/useSiteContent'
import { paragraphs, whatsappLink } from '../lib/links'

function ServiceCard({ service, onLearnMore, bookingLink }) {
  return (
    <article className="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-brand-200 hover:shadow-xl hover:shadow-brand-900/5">
      {service.image ? (
        <img src={service.image} alt={service.image_alt} className="aspect-[16/9] w-full object-cover" loading="lazy" width="480" height="270" />
      ) : null}
      <div className="flex flex-1 flex-col p-7">
        {!service.image && (
          <span className="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-900 text-white shadow-lg shadow-brand-900/20 transition duration-300 group-hover:bg-accent-500 group-hover:shadow-accent-500/30">
            <Icon name={service.icon} className="h-7 w-7" />
          </span>
        )}
        <h3 className="text-xl font-bold text-brand-900">{service.title}</h3>
        <p className="mt-3 leading-relaxed text-slate-600">{service.short_description}</p>

        {service.features?.length > 0 && (
          <ul className="mt-5 space-y-2">
            {service.features.slice(0, 4).map((feature) => (
              <li key={feature} className="flex items-start gap-2 text-sm text-slate-700">
                <Check className="mt-0.5 h-4 w-4 shrink-0 text-accent-600" aria-hidden="true" />
                {feature}
              </li>
            ))}
          </ul>
        )}

        <div className="mt-auto flex flex-wrap items-center gap-3 pt-7">
          {service.button_label && (
            <ButtonLink href={bookingLink} external variant="whatsapp" size="sm">
              <WhatsAppIcon className="h-4 w-4" /> {service.button_label}
            </ButtonLink>
          )}
          {service.description && (
            <button
              type="button"
              onClick={() => onLearnMore(service)}
              className="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-accent-600"
              aria-haspopup="dialog"
            >
              Learn more <ArrowRight className="h-4 w-4" aria-hidden="true" />
              <span className="sr-only">about {service.title}</span>
            </button>
          )}
        </div>
      </div>
    </article>
  )
}

function ServiceDialog({ service, bookingLink, onClose }) {
  const ref = useRef(null)

  useEffect(() => {
    const dialog = ref.current
    if (service && dialog && !dialog.open) dialog.showModal()
  }, [service])

  if (!service) return null

  return (
    <dialog
      ref={ref}
      onClose={onClose}
      onClick={(e) => e.target === ref.current && ref.current.close()}
      aria-labelledby="service-dialog-title"
      className="m-auto w-[calc(100%-2rem)] max-w-lg rounded-3xl p-0 shadow-2xl backdrop:bg-brand-950/60 backdrop:backdrop-blur-sm"
    >
      <div className="p-7 sm:p-8">
        <div className="flex items-start justify-between gap-4">
          <span className="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-900 text-white">
            <Icon name={service.icon} className="h-7 w-7" />
          </span>
          <button type="button" onClick={() => ref.current?.close()} className="rounded-full p-2 text-slate-500 hover:bg-slate-100" aria-label="Close">
            <X className="h-5 w-5" />
          </button>
        </div>
        <h3 id="service-dialog-title" className="mt-5 text-2xl font-extrabold text-brand-900">{service.title}</h3>
        {paragraphs(service.description).map((p, i) => (
          <p key={i} className="mt-3 leading-relaxed text-slate-600">{p}</p>
        ))}
        {service.features?.length > 0 && (
          <ul className="mt-5 space-y-2">
            {service.features.map((feature) => (
              <li key={feature} className="flex items-start gap-2 text-slate-700">
                <Check className="mt-1 h-4 w-4 shrink-0 text-accent-600" aria-hidden="true" /> {feature}
              </li>
            ))}
          </ul>
        )}
        <div className="mt-7 flex flex-col gap-3 sm:flex-row">
          <ButtonLink href={bookingLink} external variant="whatsapp" className="flex-1">
            <WhatsAppIcon className="h-5 w-5" /> {service.button_label || 'Book on WhatsApp'}
          </ButtonLink>
          <Button type="button" variant="outline" onClick={() => ref.current?.close()}>Close</Button>
        </div>
      </div>
    </dialog>
  )
}

export default function Services() {
  const { site, sections, services } = useSite()
  const [selected, setSelected] = useState(null)
  const section = sections.services || {}

  if (section.is_active === false || services.length === 0) return null

  const linkFor = (service) => whatsappLink(site.whatsapp_number, service.whatsapp_message || site.whatsapp_message)

  return (
    <section id="services" aria-labelledby="services-heading" className="bg-slate-50 py-20 lg:py-28">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Reveal>
          <SectionHeading id="services-heading" eyebrow={section.eyebrow} heading={section.heading || 'Our Services'} content={section.content} />
        </Reveal>
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {services.map((service, i) => (
            <Reveal key={service.id} delay={(i % 3) * 100} className="h-full">
              <ServiceCard service={service} bookingLink={linkFor(service)} onLearnMore={setSelected} />
            </Reveal>
          ))}
        </div>
      </div>
      <ServiceDialog service={selected} bookingLink={selected ? linkFor(selected) : '#'} onClose={() => setSelected(null)} />
    </section>
  )
}
