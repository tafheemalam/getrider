import { CircleCheck, LoaderCircle, Send } from 'lucide-react'
import { useState } from 'react'
import Button from '../components/ui/Button'
import { useSite } from '../hooks/useSiteContent'
import { submitContactForm } from '../lib/api'

const EMPTY = { name: '', phone: '', email: '', subject: '', message: '', website: '' }

function validate(values) {
  const errors = {}
  if (values.name.trim().length < 2) errors.name = 'Please enter your name.'
  if (!/^[0-9+\-\s()]{7,20}$/.test(values.phone.trim())) errors.phone = 'Please enter a valid phone number, e.g. 0312 3333949.'
  if (values.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email.trim())) errors.email = 'Please enter a valid email address.'
  if (values.subject.trim().length < 2) errors.subject = 'Please enter a subject.'
  if (values.message.trim().length < 5) errors.message = 'Please write a short message.'
  return errors
}

const inputClass = (hasError) =>
  `w-full rounded-xl border bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-4 ${
    hasError ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-200 focus:border-brand-500 focus:ring-brand-100'
  }`

function Field({ id, label, required, error, children }) {
  return (
    <div>
      <label htmlFor={id} className="mb-1.5 block text-sm font-semibold text-slate-700">
        {label} {required ? <span className="text-accent-600">*</span> : <span className="font-normal text-slate-400">(optional)</span>}
      </label>
      {children}
      {error && (
        <p id={`${id}-error`} className="mt-1.5 text-sm text-red-600" role="alert">
          {error}
        </p>
      )}
    </div>
  )
}

export default function ContactForm() {
  const { site } = useSite()
  const [values, setValues] = useState(EMPTY)
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState('idle') // idle | sending | sent | error
  const [message, setMessage] = useState('')

  const update = (field) => (e) => {
    setValues((v) => ({ ...v, [field]: e.target.value }))
    if (errors[field]) setErrors((errs) => ({ ...errs, [field]: undefined }))
  }

  const fieldProps = (field) => ({
    id: `contact-${field}`,
    name: field,
    value: values[field],
    onChange: update(field),
    'aria-invalid': errors[field] ? 'true' : undefined,
    'aria-describedby': errors[field] ? `contact-${field}-error` : undefined,
    className: inputClass(errors[field]),
  })

  async function handleSubmit(e) {
    e.preventDefault()
    const clientErrors = validate(values)
    setErrors(clientErrors)
    if (Object.keys(clientErrors).length) {
      document.getElementById(`contact-${Object.keys(clientErrors)[0]}`)?.focus()
      return
    }

    setStatus('sending')
    try {
      const response = await submitContactForm(values)
      setStatus('sent')
      setMessage(response.message || site.contact_success_message)
      setValues(EMPTY)
    } catch (error) {
      setStatus('error')
      setMessage(error.message)
      if (error.errors) {
        setErrors(Object.fromEntries(Object.entries(error.errors).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v])))
      }
    }
  }

  if (status === 'sent') {
    return (
      <div className="flex h-full flex-col items-center justify-center rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-100" role="status">
        <span className="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
          <CircleCheck className="h-9 w-9" aria-hidden="true" />
        </span>
        <h3 className="mt-5 text-2xl font-bold text-brand-900">Message sent</h3>
        <p className="mt-2 max-w-sm text-slate-600">{message}</p>
        <Button type="button" variant="outline" className="mt-6" onClick={() => setStatus('idle')}>
          Send another message
        </Button>
      </div>
    )
  }

  return (
    <form onSubmit={handleSubmit} noValidate className="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100 sm:p-8" aria-label="Contact form">
      <div className="grid gap-5 sm:grid-cols-2">
        <Field id="contact-name" label="Name" required error={errors.name}>
          <input type="text" autoComplete="name" maxLength={100} placeholder="Your full name" {...fieldProps('name')} />
        </Field>
        <Field id="contact-phone" label="Phone Number" required error={errors.phone}>
          <input type="tel" autoComplete="tel" inputMode="tel" maxLength={20} placeholder="03XX XXXXXXX" {...fieldProps('phone')} />
        </Field>
        <Field id="contact-email" label="Email" error={errors.email}>
          <input type="email" autoComplete="email" maxLength={120} placeholder="you@example.com" {...fieldProps('email')} />
        </Field>
        <Field id="contact-subject" label="Subject" required error={errors.subject}>
          <input type="text" maxLength={150} placeholder="e.g. Parcel pickup from Saddar" {...fieldProps('subject')} />
        </Field>
        <div className="sm:col-span-2">
          <Field id="contact-message" label="Message" required error={errors.message}>
            <textarea rows={5} maxLength={3000} placeholder="Pickup location, destination and what needs to be delivered…" {...fieldProps('message')} />
          </Field>
        </div>
        {/* Honeypot: hidden from people, filled by spam bots. */}
        <div className="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
          <label htmlFor="contact-website">Website</label>
          <input id="contact-website" name="website" type="text" tabIndex={-1} autoComplete="off" value={values.website} onChange={update('website')} />
        </div>
      </div>

      {status === 'error' && message && (
        <p className="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert">{message}</p>
      )}

      <Button type="submit" variant="accent" size="lg" className="mt-6 w-full sm:w-auto" disabled={status === 'sending'}>
        {status === 'sending' ? (
          <><LoaderCircle className="h-5 w-5 animate-spin" aria-hidden="true" /> Sending…</>
        ) : (
          <><Send className="h-5 w-5" aria-hidden="true" /> Send Message</>
        )}
      </Button>
      <p className="mt-4 text-xs text-slate-500">For bookings, WhatsApp or a phone call is the quickest way to reach us.</p>
    </form>
  )
}
