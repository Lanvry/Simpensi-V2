tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f4fbff',
                    100: '#eaf6fd',
                    200: '#cdeafb',
                    300: '#9dd7f5',
                    400: '#6ac3ee',  // Lebih soft dari sebelumnya
                    500: '#3caee3',  // Dulu: #0ea5e9 (terlalu tajam)
                    600: '#2a90cb',
                    700: '#2276a9',
                    800: '#1d5f89',
                    900: '#184c6d',
                },
                secondary: {
                    500: '#7c3aed', // sedikit lebih soft dari #6d28d9
                },
                dark: {
                    800: '#283345', // Lebih terang dari #1e293b
                    900: '#1b2433'  // Lebih terang dari #0f172a
                }
            },

            boxShadow: {
                'soft': '0 4px 24px -2px rgba(0, 0, 0, 0.05)',
                'soft-lg': '0 10px 40px -3px rgba(0, 0, 0, 0.08)',
                'glow': '0 0 20px -5px rgba(14, 165, 233, 0.3)',
                'card': '0 4px 30px rgba(0, 0, 0, 0.08)',
                'card-hover': '0 15px 45px rgba(0, 0, 0, 0.12)',
                'sidebar': '4px 0 20px rgba(0, 0, 0, 0.05)'
            },
            animation: {
                'fade-in': 'fadeIn 0.4s ease-out forwards',
                'slide-up': 'slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'float': 'float 6s ease-in-out infinite',
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite'
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' }
                },
                slideUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' }
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-8px)' }
                }
            }
        }
    },
     content: ["./*.html", "./*.blade.php"]
}