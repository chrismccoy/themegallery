/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        surface: '#09090b', // page background — near-black zinc
        panel: '#18181b', // card / component background
        subtle: '#27272a', // borders
        muted: '#8a8a93', // muted text (raised from #71717a for AA contrast)
        accent: '#a1a1aa', // secondary text
        bright: '#fafafa', // primary text
        pop: '#22d3ee', // cyan — primary accent
        warm: '#f472b6', // pink — secondary accent
      },
      fontFamily: {
        mono: [
          'ui-monospace',
          'SFMono-Regular',
          'Menlo',
          'Monaco',
          'Consolas',
          'monospace',
        ],
      },
      borderRadius: {
        sharp: '6px',
      },
    },
  },
  plugins: [],
};
