import { Mail, MapPin, Phone } from 'lucide-react'
import { WhatsAppIcon } from '../components/ui/BrandIcons'
import Reveal from '../components/ui/Reveal'
import SectionHeading from '../components/ui/SectionHeading'
import { useSite } from '../hooks/useSiteContent'
import { telLink, whatsappLink } from '../lib/links'
import ContactForm from './ContactForm'

export default function Contact() {
  const { site, sections } = useSite()
  const section = sections.contact || {}

  const cards = [
    { icon: Phone, label: 'Call us', value: site.phone, href: telLink(site.phone_link), tone: 'bg-brand-900 text-white' },
    { icon: WhatsAppIcon, label: 'WhatsApp', value: 'Book a rider on WhatsApp', href: whatsappLink(site.whatsapp_number, site.whatsapp_message), external: true, tone: 'bg-whatsapp text-white' },
    site.email && { icon: Mail, label: 'Email', value: site.email, href: `mailto:${site.email}`, tone: 'bg-brand-50 text-brand-700' },
    { icon: MapPin, label: 'Location', value: site.address, tone: 'bg-accent-100 text-accent-700' },
  ].filter(Boolean)

  return (
    <section id="contact" aria-labelledby="contact-heading" className="bg-slate-50 py-20 lg:py-28">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Reveal>
          <SectionHeading id="contact-heading" eyebrow={section.eyebrow} heading={section.heading || 'Contact Us'} content={section.content} />
        </Reveal>

        <div className="grid gap-8 lg:grid-cols-5">
          <Reveal className="space-y-4 lg:col-span-2">
            <div className="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
              <p className="text-sm font-semibold uppercase tracking-wider text-slate-500">Business</p>
              <p className="mt-1 text-2xl font-extrabold text-brand-900">{site.company_name}</p>
              {site.tagline && <p className="mt-1 text-slate-600">{site.tagline}</p>}
            </div>
            {cards.map(({ icon: CardIcon, label, value, href, external, tone }) => {
              const content = (
                <>
                  <span className={`flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl ${tone}`}>
                    <CardIcon className="h-6 w-6" aria-hidden="true" />
                  </span>
                  <span className="min-w-0">
                    <span className="block text-sm text-slate-500">{label}</span>
                    <span className="block break-words font-bold text-brand-900">{value}</span>
                  </span>
                </>
              )
              const classes = 'flex items-center gap-4 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100'
              return href ? (
                <a key={label} href={href} className={`${classes} transition hover:-translate-y-0.5 hover:shadow-md`} {...(external ? { target: '_blank', rel: 'noopener noreferrer' } : {})}>
                  {content}
                </a>
              ) : (
                <div key={label} className={classes}>{content}</div>
              )
            })}
          </Reveal>

          <Reveal className="lg:col-span-3" delay={100}>
            <ContactForm />
          </Reveal>
        </div>

        {site.maps_embed_url && (
          <Reveal className="mt-8 overflow-hidden rounded-3xl shadow-sm ring-1 ring-slate-100">
            <iframe
              src={site.maps_embed_url}
              title={`${site.company_name} location map — ${site.address}`}
              className="h-80 w-full border-0 lg:h-96"
              loading="lazy"
              referrerPolicy="no-referrer-when-downgrade"
              allowFullScreen
            />
          </Reveal>
        )}
      </div>
    </section>
  )
}
