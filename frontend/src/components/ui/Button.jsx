const VARIANTS = {
  whatsapp: 'bg-whatsapp text-white shadow-lg shadow-whatsapp/25 hover:bg-whatsapp-dark',
  accent: 'bg-accent-500 text-white shadow-lg shadow-accent-500/25 hover:bg-accent-600',
  primary: 'bg-brand-900 text-white hover:bg-brand-800',
  outline: 'border-2 border-brand-900/15 text-brand-900 hover:border-brand-900 hover:bg-brand-900 hover:text-white',
  'outline-light': 'border-2 border-white/30 text-white hover:border-white hover:bg-white hover:text-brand-900',
  light: 'bg-white text-brand-900 shadow-lg hover:bg-brand-50',
}

const SIZES = {
  sm: 'px-4 py-2 text-sm',
  md: 'px-5 py-3 text-sm sm:text-base',
  lg: 'px-7 py-4 text-base',
}

const base =
  'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 disabled:pointer-events-none disabled:opacity-60'

export function buttonClasses(variant = 'accent', size = 'md', extra = '') {
  return `${base} ${VARIANTS[variant]} ${SIZES[size]} ${extra}`
}

/** Link styled as a button. External links open in a new tab safely. */
export function ButtonLink({ href, variant, size, className = '', external = false, children, ...props }) {
  return (
    <a
      href={href}
      className={buttonClasses(variant, size, className)}
      {...(external ? { target: '_blank', rel: 'noopener noreferrer' } : {})}
      {...props}
    >
      {children}
    </a>
  )
}

export default function Button({ variant, size, className = '', children, ...props }) {
  return (
    <button className={buttonClasses(variant, size, className)} {...props}>
      {children}
    </button>
  )
}
