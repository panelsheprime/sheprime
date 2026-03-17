const colors = require('tailwindcss/colors');

const gray = {
    50: 'hsl(210, 100%, 98%)',
    100: 'hsl(210, 92%, 95%)',
    200: 'hsl(212, 82%, 88%)',
    300: 'hsl(214, 70%, 74%)',
    400: 'hsl(216, 58%, 61%)',
    500: 'hsl(218, 58%, 50%)',
    600: 'hsl(220, 62%, 41%)',
    700: 'hsl(222, 67%, 33%)',
    800: 'hsl(223, 72%, 24%)',
    900: 'hsl(224, 78%, 16%)',
};

module.exports = {
    content: [
        './resources/scripts/**/*.{js,ts,tsx}',
    ],
    theme: {
        extend: {
            fontFamily: {
                header: ['"IBM Plex Sans"', '"Roboto"', 'system-ui', 'sans-serif'],
            },
            colors: {
                black: '#0b1d3a',
                // "primary" and "neutral" are deprecated, prefer the use of "blue" and "gray"
                // in new code.
                primary: colors.red,
                gray: gray,
                neutral: gray,
                cyan: colors.blue,
            },
            fontSize: {
                '2xs': '0.625rem',
            },
            transitionDuration: {
                250: '250ms',
            },
            borderColor: theme => ({
                default: theme('colors.neutral.400', 'currentColor'),
            }),
        },
    },
    plugins: [
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/forms')({
            strategy: 'class',
        }),
    ]
};
