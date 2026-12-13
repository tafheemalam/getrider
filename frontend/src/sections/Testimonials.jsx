import { Quote, Star } from 'lucide-react'
import Reveal from '../components/ui/Reveal'
import SectionHeading from '../components/ui/SectionHeading'
import { useSite } from '../hooks/useSiteContent'

/** Only rendered when the owner has enabled at least one testimonial. */
export default function Testimonials() {
  const { sections, testimonials } = useSite()
  const section = sections.testimonials || {}
  if (section.is_active === false || testimonials.length === 0) return null

  return (
    <section id="testimonials" aria-labelledby="testimonials-heading" className="bg-slate-50 py-20 lg:py-28">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Reveal>
          <SectionHeading id="testimonials-heading" eyebrow={section.eyebrow} heading={section.heading || 'What our customers say'} content={section.content} />
        </Reveal>
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {testimonials.map((t, i) => (
            <Reveal key={t.id} delay={(i % 3) * 100}>
              <figure className="flex h-full flex-col rounded-3xl bg-white p-7 shadow-sm ring-1 ring-slate-100">
                <Quote className="h-8 w-8 text-accent-500" aria-hidden="true" />
                {t.rating > 0 && (
                  <div className="mt-4 flex gap-0.5" role="img" aria-label={`Rated ${t.rating} out of 5`}>
                    {Array.from({ length: 5 }, (_, s) => (
                      <Star key={s} className={`h-4 w-4 ${s < t.rating ? 'fill-amber-400 text-amber-400' : 'text-slate-300'}`} aria-hidden="true" />
                    ))}
                  </div>
                )}
                <blockquote className="mt-4 flex-1 leading-relaxed text-slate-700">“{t.message}”</blockquote>
                <figcaption className="mt-6 flex items-center gap-3">
                  {t.photo ? (
                    <img src={t.photo} alt="" className="h-11 w-11 rounded-full object-cover" loading="lazy" width="44" height="44" />
                  ) : (
                    <span className="flex h-11 w-11 items-center justify-center rounded-full bg-brand-900 font-bold text-white" aria-hidden="true">
                      {t.name.charAt(0)}
                    </span>
                  )}
                  <span>
                    <span className="block font-bold text-brand-900">{t.name}</span>
                    {t.designation && <span className="block text-sm text-slate-500">{t.designation}</span>}
                  </span>
                </figcaption>
              </figure>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  )
}
