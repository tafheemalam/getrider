import { paragraphs } from '../../lib/links'

export default function SectionHeading({ eyebrow, heading, content, align = 'center', light = false, id }) {
  const centered = align === 'center'
  return (
    <div className={`${centered ? 'mx-auto max-w-2xl text-center' : 'max-w-xl'} mb-12 lg:mb-16`}>
      {eyebrow && (
        <p className={`mb-3 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] ${light ? 'text-accent-300' : 'text-accent-600'}`}>
          <span className="h-0.5 w-6 rounded bg-current" aria-hidden="true" />
          {eyebrow}
        </p>
      )}
      {heading && (
        <h2 id={id} className={`text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl ${light ? 'text-white' : 'text-brand-900'}`}>
          {heading}
        </h2>
      )}
      {paragraphs(content).map((p, i) => (
        <p key={i} className={`mt-4 text-base leading-relaxed sm:text-lg ${light ? 'text-slate-300' : 'text-slate-600'}`}>
          {p}
        </p>
      ))}
    </div>
  )
}
