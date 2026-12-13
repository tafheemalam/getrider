import { Phone } from 'lucide-react'
import FloatingWhatsApp from './components/layout/FloatingWhatsApp'
import Footer from './components/layout/Footer'
import Header from './components/layout/Header'
import { WhatsAppIcon } from './components/ui/BrandIcons'
import { SiteContext, useSiteContentLoader } from './hooks/useSiteContent'
import About from './sections/About'
import CallToAction from './sections/CallToAction'
import Contact from './sections/Contact'
import Hero from './sections/Hero'
import HowItWorks from './sections/HowItWorks'
import Services from './sections/Services'
import Testimonials from './sections/Testimonials'
import WhyChooseUs from './sections/WhyChooseUs'

function Loading() {
  return (
    <div className="flex min-h-screen items-center justify-center bg-brand-900" role="status" aria-live="polite">
      <span className="h-10 w-10 animate-spin rounded-full border-4 border-white/20 border-t-accent-500" />
      <span className="sr-only">Loading…</span>
    </div>
  )
}

/** Shown if content can't be loaded; keeps the booking channels reachable. */
function LoadError({ error }) {
  const maintenance = error?.status === 503
  return (
    <main className="flex min-h-screen items-center justify-center bg-brand-900 p-6 text-center">
      <div className="max-w-md">
        <p className="text-3xl font-extrabold text-white">Get<span className="text-accent-500">Rider</span></p>
        <p className="mt-4 text-slate-300">
          {maintenance ? error.message : 'We could not load the website right now. You can still book a rider:'}
        </p>
        <div className="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
          <a href="https://wa.me/923123333949" className="inline-flex items-center justify-center gap-2 rounded-full bg-whatsapp px-6 py-3 font-semibold text-white">
            <WhatsAppIcon className="h-5 w-5" /> WhatsApp
          </a>
          <a href="tel:+923123333949" className="inline-flex items-center justify-center gap-2 rounded-full bg-accent-500 px-6 py-3 font-semibold text-white">
            <Phone className="h-5 w-5" aria-hidden="true" /> 0312 3333949
          </a>
        </div>
      </div>
    </main>
  )
}

export default function App() {
  const state = useSiteContentLoader()

  if (state.status === 'loading') return <Loading />
  if (state.status === 'error') return <LoadError error={state.error} />

  return (
    <SiteContext.Provider value={state.data}>
      <a href="#main" className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-semibold focus:text-brand-900">
        Skip to content
      </a>
      <Header />
      <main id="main">
        <Hero />
        <About />
        <Services />
        <HowItWorks />
        <WhyChooseUs />
        <Testimonials />
        <CallToAction />
        <Contact />
      </main>
      <Footer />
      <FloatingWhatsApp />
    </SiteContext.Provider>
  )
}
