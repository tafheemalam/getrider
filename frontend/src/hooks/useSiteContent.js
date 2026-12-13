import { createContext, useContext, useEffect, useState } from 'react'
import { fetchSiteContent } from '../lib/api'

export const SiteContext = createContext(null)

export function useSite() {
  const value = useContext(SiteContext)
  if (!value) throw new Error('useSite must be used inside <SiteContext.Provider>')
  return value
}

export function useSiteContentLoader() {
  const [state, setState] = useState(() =>
    window.__GETRIDER__ ? { status: 'ready', data: window.__GETRIDER__ } : { status: 'loading', data: null },
  )

  useEffect(() => {
    if (state.status !== 'loading') return
    let cancelled = false
    fetchSiteContent()
      .then((data) => !cancelled && setState({ status: 'ready', data }))
      .catch((error) => !cancelled && setState({ status: 'error', error }))
    return () => {
      cancelled = true
    }
  }, [state.status])

  return state
}
