import { Check } from 'lucide-react'
import Icon from '../components/ui/Icon'
import Reveal from '../components/ui/Reveal'
import { useSite } from '../hooks/useSiteContent'
import { paragraphs } from '../lib/links'

export default function About() {
  const { site, sections, services } = useSite()
  const about = sections.about
  if (!about?.is_active) return null

  return (
    <section id="about" aria-labelledby="about-heading" className="py-20 lg:py-28">
      <div className="mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
        <Reveal className="relative order-2 lg:order-1">
          {about.image ? (
            <img
              src={about.image}
              alt={about.image_alt || `About ${site.company_name}`}
              className="aspect-[4/3] w-full rounded-[2rem] object-cover shadow-xl"
              loading="lazy"
              width="640"
              height="480"
            />
          ) : (
            <div className="relative rounded-[2rem] bg-gradient-to-br from-brand-50 to-accent-50 p-8 sm:p-10 sm:pb-20">
              <p className="text-sm font-bold uppercase tracking-wider text-brand-700">We deliver</p>
              <ul className="mt-6 grid gap-3 sm:grid-cols-2">
                {services.map((service) => (
                  <li key={service.id} className="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                    <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-900 text-white">
                      <Icon name={service.icon} className="h-5 w-5" />
                    </span>
                    <span className="text-sm font-semibold text-brand-900">{service.title}</span>
                  </li>
                ))}
              </ul>
              <p className="mt-6 flex items-center gap-2 text-sm font-semibold text-slate-600">
                <Check className="h-4 w-4 text-accent-600" aria-hidden="true" /> Across Karachi · Book on WhatsApp or call
              </p>
            </div>
          )}
          <div className="absolute -bottom-6 -right-4 hidden rounded-2xl bg-accent-500 px-6 py-4 text-white shadow-xl sm:block lg:-right-8">
            <p className="text-sm font-medium opacity-90">{site.company_name}</p>
            <p className="text-lg font-extrabold">{site.tagline}</p>
          </div>
        </Reveal>

        <Reveal className="order-1 lg:order-2" delay={100}>
          {about.eyebrow && (
            <p className="mb-3 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-accent-600">
              <span className="h-0.5 w-6 rounded bg-current" aria-hidden="true" />
              {about.eyebrow}
            </p>
          )}
          <h2 id="about-heading" className="text-3xl font-extrabold leading-tight tracking-tight text-brand-900 sm:text-4xl">
            {about.heading}
          </h2>
          {paragraphs(about.content).map((p, i) => (
            <p key={i} className="mt-5 text-lg leading-relaxed text-slate-600">{p}</p>
          ))}

          {about.items?.length > 0 && (
            <ul className="mt-8 space-y-4">
              {about.items.map((item, i) => (
                <li key={i} className="flex gap-4">
                  <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                    <Icon name={item.icon} fallback={Check} className="h-6 w-6" />
                  </span>
                  <div>
                    <h3 className="font-bold text-brand-900">{item.title}</h3>
                    {item.description && <p className="mt-1 text-slate-600">{item.description}</p>}
                  </div>
                </li>
              ))}
            </ul>
          )}
        </Reveal>
      </div>
    </section>
  )
}
