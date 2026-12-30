/** Testes do front (React Testing Library). Os testes do back continuam no Pest. */
export default {
    testEnvironment: 'jsdom',
    roots: ['<rootDir>/tests/js'],
    setupFilesAfterEnv: ['<rootDir>/tests/js/setup.js'],
    moduleNameMapper: {
        '^@inertiajs/react$': '<rootDir>/tests/js/mocks/inertia.jsx',
        '^@/(.*)$': '<rootDir>/resources/js/$1',
    },
    collectCoverageFrom: ['resources/js/**/*.{js,jsx}', '!resources/js/app.jsx'],
};
