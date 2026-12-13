/**
 * Default hero artwork: a GetRider delivery rider on a scooter with a
 * branded delivery box. Pure SVG (no external image), so it is tiny,
 * sharp on every screen and free of licensing concerns.
 * Replaced automatically when the owner uploads a hero image in the admin.
 */
export default function RiderIllustration({ className = '', title = 'GetRider delivery rider on a scooter' }) {
  return (
    <svg viewBox="0 0 520 420" className={className} role="img" aria-labelledby="rider-title">
      <title id="rider-title">{title}</title>
      <defs>
        <linearGradient id="gr-box" x1="0" x2="0" y1="0" y2="1">
          <stop offset="0" stopColor="#fd8442" />
          <stop offset="1" stopColor="#e05510" />
        </linearGradient>
        <linearGradient id="gr-body" x1="0" x2="1" y1="0" y2="1">
          <stop offset="0" stopColor="#ffffff" />
          <stop offset="1" stopColor="#dbe5ff" />
        </linearGradient>
        <linearGradient id="gr-jacket" x1="0" x2="1" y1="0" y2="1">
          <stop offset="0" stopColor="#2f5bd8" />
          <stop offset="1" stopColor="#1a3891" />
        </linearGradient>
        <radialGradient id="gr-glow" cx="0.5" cy="0.5" r="0.5">
          <stop offset="0" stopColor="#fb6c1e" stopOpacity="0.35" />
          <stop offset="1" stopColor="#fb6c1e" stopOpacity="0" />
        </radialGradient>
      </defs>

      {/* glow + road */}
      <circle cx="270" cy="210" r="200" fill="url(#gr-glow)" />
      <ellipse cx="265" cy="372" rx="215" ry="16" fill="#000" opacity="0.25" />
      <g opacity="0.5" className="motion-safe:animate-road">
        {[0, 1, 2, 3, 4, 5, 6, 7, 8].map((i) => (
          <rect key={i} x={40 + i * 60} y="392" width="34" height="5" rx="2.5" fill="#ffffff" opacity="0.35" />
        ))}
      </g>

      {/* speed lines */}
      <g stroke="#ffffff" strokeLinecap="round" strokeWidth="5" opacity="0.35">
        <line x1="10" y1="205" x2="70" y2="205" />
        <line x1="25" y1="240" x2="80" y2="240" />
        <line x1="0" y1="275" x2="55" y2="275" />
      </g>

      {/* rear wheel */}
      <g>
        <circle cx="150" cy="330" r="44" fill="#0f172a" />
        <circle cx="150" cy="330" r="24" fill="#cbd5e1" />
        <circle cx="150" cy="330" r="9" fill="#475569" />
      </g>
      {/* front wheel */}
      <g>
        <circle cx="400" cy="330" r="44" fill="#0f172a" />
        <circle cx="400" cy="330" r="24" fill="#cbd5e1" />
        <circle cx="400" cy="330" r="9" fill="#475569" />
      </g>

      {/* scooter body */}
      <path d="M92 322c0-48 30-76 84-80h96c22 0 32 14 28 34l-8 46H210c-8-30-32-48-60-48s-52 18-58 48Z" fill="url(#gr-body)" />
      <path d="M226 300h100l14 22H226Z" fill="#1a3891" />
      <path d="M318 318 346 160h20l-10 66c34 18 56 52 58 96Z" fill="url(#gr-body)" />
      <path d="M346 160h20l-4 26h-20Z" fill="#fb6c1e" />
      <rect x="330" y="146" width="54" height="12" rx="6" fill="#0f172a" />
      <circle cx="378" cy="188" r="9" fill="#fde68a" />
      <path d="M176 242h96" stroke="#0b1f4b" strokeWidth="14" strokeLinecap="round" />

      {/* delivery box (food bag) */}
      <g>
        <rect x="58" y="118" width="134" height="114" rx="16" fill="url(#gr-box)" />
        <rect x="58" y="118" width="134" height="26" rx="13" fill="#ba420d" opacity="0.55" />
        <rect x="80" y="160" width="90" height="46" rx="10" fill="#ffffff" opacity="0.18" />
        <text x="125" y="190" textAnchor="middle" fontFamily="'Plus Jakarta Sans Variable', system-ui, sans-serif" fontWeight="800" fontSize="20" fill="#ffffff">
          GetRider
        </text>
        <rect x="104" y="232" width="42" height="12" rx="4" fill="#0b1f4b" />
      </g>

      {/* rider: leg */}
      <path d="M236 236 300 238" stroke="#0b1f4b" strokeWidth="26" strokeLinecap="round" />
      <path d="M300 238 290 300" stroke="#0b1f4b" strokeWidth="22" strokeLinecap="round" />
      <path d="M276 298h34a8 8 0 0 1 8 8v4h-50v-4a8 8 0 0 1 8-8Z" fill="#0f172a" />

      {/* rider: torso */}
      <path d="M214 240 238 146c6-22 34-28 50-12l14 14-30 92Z" fill="url(#gr-jacket)" />
      <path d="M246 150 236 192" stroke="#fb6c1e" strokeWidth="6" strokeLinecap="round" />

      {/* rider: arm to handlebar */}
      <path d="M272 160 316 176 346 156" fill="none" stroke="#1f45b8" strokeWidth="18" strokeLinecap="round" strokeLinejoin="round" />
      <circle cx="348" cy="155" r="10" fill="#f1c7a3" />

      {/* rider: head + helmet */}
      <circle cx="276" cy="112" r="20" fill="#f1c7a3" />
      <path d="M248 110a30 30 0 0 1 58-10l4 14h-62Z" fill="#fb6c1e" />
      <path d="M286 100h22l4 14h-26Z" fill="#0b1f4b" opacity="0.85" />
      <path d="M252 96c6-14 22-22 38-18" stroke="#ffffff" strokeWidth="5" strokeLinecap="round" fill="none" opacity="0.6" />

      {/* location pin */}
      <g className="motion-safe:animate-float">
        <path d="M455 70c-17 0-30 13-30 30 0 22 30 52 30 52s30-30 30-52c0-17-13-30-30-30Z" fill="#ffffff" />
        <circle cx="455" cy="100" r="11" fill="#fb6c1e" />
      </g>
    </svg>
  )
}
