import { Menu, Phone, X } from 'lucide-react'
import { useEffect, useState } from 'react'
import { useActiveSection } from '../../hooks/useActiveSection'
import { useScrolled } from '../../hooks/useScrolled'
import { useSite } from '../../hooks/useSiteContent'
import { telLink, whatsappLink } from '../../lib/links'
import { NAV_ITEMS } from '../../lib/navigation'
import { WhatsAppIcon } from '../ui/BrandIcons'
import { ButtonLink } from '../ui/Button'
import Logo from '../ui/Logo'

const SECTION_IDS = NAV_ITEMS.map((item) => item.id)

export default function Header() {
  const { site } = useSite()
  const scrolled = useScrolled()
  const active = useActiveSection(SECTION_IDS)
  const [open, setOpen] = useState(false)
  const solid = scrolled || open
  const bookLink = whatsappLink(site.whatsapp_number, site.whatsapp_message)

  // Close the mobile menu with Escape and lock page scroll while it is open.
  useEffect(() => {
    if (!open) return
    const onKey = (e) => e.key === 'Escape' && setOpen(false)
    document.addEventListener('keydown', onKey)
    document.body.style.overflow = 'hidden'
    return () => {
      document.removeEventListener('keydown', onKey)
      document.body.style.overflow = ''
    }
  }, [open])

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        solid ? 'bg-white/95 shadow-[0_4px_30px_rgba(11,31,75,0.08)] backdrop-blur-md' : 'bg-transparent'
      }`}
    >
      <nav className="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="Main">
        <a href="#home" className="shrink-0" aria-label={`${site.company_name} — home`} onClick={() => setOpen(false)}>
          <Logo light={!solid} />
        </a>

        <ul className="hidden items-center gap-1 lg:flex">
          {NAV_ITEMS.map((item) => (
            <li key={item.id}>
              <a
                href={`#${item.id}`}
                aria-current={active === item.id ? 'true' : undefined}
                className={`rounded-full px-3.5 py-2 text-sm font-semibold transition-colors ${
                  active === item.id
                    ? solid ? 'bg-brand-50 text-brand-700' : 'bg-white/15 text-white'
                    : solid ? 'text-slate-600 hover:text-brand-900' : 'text-white/80 hover:text-white'
                }`}
              >
                {item.label}
              </a>
            </li>
          ))}
        </ul>

        <div className="flex items-center gap-2">
          <a
            href={telLink(site.phone_link)}
            className={`hidden items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold xl:inline-flex ${solid ? 'text-brand-900' : 'text-white'}`}
          >
            <Phone className="h-4 w-4" aria-hidden="true" />
            {site.phone}
          </a>
          <ButtonLink href={bookLink} external variant="accent" size="sm" className="whitespace-nowrap max-sm:hidden">
            <WhatsAppIcon className="h-4 w-4" />
            {site.header_button_label || 'Book a Rider'}
          </ButtonLink>
          <button
            type="button"
            onClick={() => setOpen((v) => !v)}
            className={`rounded-full p-2.5 lg:hidden ${solid ? 'text-brand-900 hover:bg-brand-50' : 'text-white hover:bg-white/10'}`}
            aria-expanded={open}
            aria-controls="mobile-menu"
            aria-label={open ? 'Close menu' : 'Open menu'}
          >
            {open ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
          </button>
        </div>
      </nav>

      {/* Mobile menu */}
      <div
        id="mobile-menu"
        className={`overflow-hidden border-t border-slate-100 bg-white transition-[max-height] duration-300 lg:hidden ${open ? 'max-h-[80vh]' : 'max-h-0 border-t-0'}`}
        hidden={!open}
      >
        <ul className="space-y-1 px-4 py-4">
          {NAV_ITEMS.map((item) => (
            <li key={item.id}>
              <a
                href={`#${item.id}`}
                onClick={() => setOpen(false)}
                className={`block rounded-xl px-4 py-3 font-semibold ${active === item.id ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50'}`}
              >
                {item.label}
              </a>
            </li>
          ))}
        </ul>
        <div className="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2">
          <ButtonLink href={bookLink} external variant="whatsapp" onClick={() => setOpen(false)}>
            <WhatsAppIcon className="h-5 w-5" /> {site.header_button_label || 'Book a Rider'}
          </ButtonLink>
          <ButtonLink href={telLink(site.phone_link)} variant="outline">
            <Phone className="h-5 w-5" aria-hidden="true" /> Call {site.phone}
          </ButtonLink>
        </div>
      </div>
    </header>
  )
}
