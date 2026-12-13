import { useSite } from '../../hooks/useSiteContent'

/** The GetRider "G + arrow" mark (same artwork as backend/public/images/logo-mark.svg). */
export function LogoMark({ className = 'h-9 w-9' }) {
  return (
    <svg viewBox="150 86 764 764" fill="none" className={className} aria-hidden="true" focusable="false">
      <path d="M859 489A330 330 0 1 1 775 245" stroke="#FB6C1E" strokeWidth="94" />
      <circle cx="775" cy="245" r="47" fill="#FB6C1E" />
      <path
        d="M624 484H862M789 393L880 484L789 576"
        stroke="#20AE64"
        strokeWidth="47"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  )
}

/** "GetRider" → "Get Rider", matching the wordmark in the logo. */
function wordmark(name) {
  return String(name || 'GetRider').replace(/([a-z])([A-Z])/g, '$1 $2')
}

/**
 * Site logo. An image uploaded in Admin → Settings → General replaces it;
 * otherwise the built-in mark + wordmark is shown (light variant on dark backgrounds).
 */
export default function Logo({ light = false, className = '' }) {
  const { site } = useSite()

  if (site.logo) {
    return <img src={site.logo} alt={site.company_name} className={`h-10 w-auto ${className}`} width="160" height="40" />
  }

  return (
    <span className={`inline-flex items-center gap-2 ${className}`}>
      <LogoMark className="h-9 w-9 shrink-0" />
      <span className={`font-logo text-[1.4rem] font-bold leading-none tracking-tight ${light ? 'text-white' : 'text-neutral-950'}`}>
        {wordmark(site.company_name)}
      </span>
    </span>
  )
}
