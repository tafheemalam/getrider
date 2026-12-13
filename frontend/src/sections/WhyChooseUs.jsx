import { Check } from 'lucide-react'
import Icon from '../components/ui/Icon'
import Reveal from '../components/ui/Reveal'
import SectionHeading from '../components/ui/SectionHeading'
import { useSite } from '../hooks/useSiteContent'

export default function WhyChooseUs() {
  const { sections } = useSite()
  const section = sections.why_choose_us
  if (!section?.is_active || !section.items?.length) return null

  return (
    <section id="why-choose-us" aria-labelledby="why-heading" className="relative overflow-hidden bg-brand-900 py-20 lg:py-28">
      <div className="pointer-events-none absolute inset-0" aria-hidden="true">
        <div className="absolute -left-24 top-10 h-72 w-72 rounded-full bg-brand-600/40 blur-3xl" />
        <div className="absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-accent-500/20 blur-3xl" />
      </div>
      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Reveal>
          <SectionHeading id="why-heading" light eyebrow={section.eyebrow} heading={section.heading} content={section.content} />
        </Reveal>
        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          {section.items.map((item, i) => (
            <Reveal key={i} delay={(i % 3) * 100}>
              <div className="h-full rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur transition duration-300 hover:-translate-y-1 hover:border-accent-500/50 hover:bg-white/10">
                <span className="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-500 text-white shadow-lg shadow-accent-500/30">
                  <Icon name={item.icon} fallback={Check} className="h-6 w-6" />
                </span>
                <h3 className="mt-5 text-lg font-bold text-white">{item.title}</h3>
                {item.description && <p className="mt-2 leading-relaxed text-slate-300">{item.description}</p>}
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  )
}
