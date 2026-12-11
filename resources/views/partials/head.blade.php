<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#1c2024">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
{{-- Tailwind via CDN keeps setup simple. For high traffic, compile it with Vite (see README). --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { display: ['"Barlow Condensed"','Impact','sans-serif'], sans: ['Barlow','system-ui','sans-serif'] },
  colors: { asphalt: '#1c2024', lane: '#f2b705', concrete: '#e8e6e1', paint: '#faf9f7', ink: '#2b3036' },
  boxShadow: { soft: '0 1px 2px rgba(28,32,36,.06), 0 12px 28px -14px rgba(28,32,36,.22)' }
}}}
</script>
<style>
  html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
  body{font-variant-numeric:tabular-nums}
  .lane-line{height:4px;background:repeating-linear-gradient(90deg,#f2b705 0 28px,transparent 28px 52px);background-size:52px 4px}
  .lane-line.drive{animation:lane 1.4s cubic-bezier(.2,.7,.2,1) 1}
  @keyframes lane{from{background-position:-260px 0}to{background-position:0 0}}
  .plate{background:#fff;border:2px solid #1c2024;border-radius:6px;box-shadow:inset 0 0 0 2px #fff,inset 0 0 0 3px #1c2024}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-height:44px;padding:.65rem 1.15rem;border-radius:.5rem;font-weight:600;transition:filter .15s,background-color .15s,transform .05s}
  .btn:active{transform:translateY(1px)}
  .btn-primary{background:#f2b705;color:#1c2024}.btn-primary:hover{filter:brightness(.95)}
  .btn-dark{background:#1c2024;color:#faf9f7}.btn-dark:hover{background:#2b3036}
  .btn-ghost{background:#fff;border:1px solid #e8e6e1;color:#1c2024}.btn-ghost:hover{border-color:#1c2024}
  :focus-visible{outline:3px solid #f2b705;outline-offset:2px}
  input:not([type=checkbox]):not([type=radio]):not([type=file]):focus,select:focus,textarea:focus{outline:none;border-color:#1c2024!important;box-shadow:0 0 0 3px rgba(242,183,5,.45)!important}
  input:not([type=checkbox]):not([type=radio]):not([type=file]),select{min-height:42px}
  input[type=checkbox],input[type=radio]{accent-color:#1c2024;width:1.05rem;height:1.05rem}
  @media (max-width:767px){input,select,textarea{font-size:16px!important}}
  @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>
