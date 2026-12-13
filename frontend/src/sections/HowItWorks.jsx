import Icon from '../components/ui/Icon'
import Reveal from '../components/ui/Reveal'
import SectionHeading from '../components/ui/SectionHeading'
import { useSite } from '../hooks/useSiteContent'

export default function HowItWorks() {
  const { sections } = useSite()
  const section = sections.how_it_works
  if (!section?.is_active || !section.items?.length) return null

  return (
    <section id="how-it-works" aria-labelledby="how-heading" className="py-20 lg:py-28">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Reveal>
          <SectionHeading id="how-heading" eyebrow={section.eyebrow} heading={section.heading} content={section.content} />
        </Reveal>

        <ol className="relative grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
          {/* connecting line on desktop */}
          <div className="absolute left-[12.5%] right-[12.5%] top-10 hidden border-t-2 border-dashed border-brand-200 lg:block" aria-hidden="true" />
          {section.items.map((step, i) => (
            <Reveal as="li" key={i} delay={i * 120} className="relative text-center">
              <div className="relative mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-brand-700 shadow-lg ring-1 ring-slate-100 transition hover:-translate-y-1 hover:text-accent-600">
                <Icon name={step.icon} className="h-9 w-9" />
                <span className="absolute -right-2 -top-2 flex h-8 w-8 items-center justify-center rounded-full bg-accent-500 text-sm font-extrabold text-white ring-4 ring-white">
                  {i + 1}
                </span>
              </div>
              <h3 className="mt-6 text-lg font-bold text-brand-900">{step.title}</h3>
              {step.description && <p className="mx-auto mt-2 max-w-xs leading-relaxed text-slate-600">{step.description}</p>}
            </Reveal>
          ))}
        </ol>
      </div>
    </section>
  )
}
