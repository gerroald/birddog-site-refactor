module.exports = {
  root: true,
  env: {
    browser: true,
    es2021: true,
    node: true,
  },
  extends: ['eslint:recommended'],
  parserOptions: {
    ecmaVersion: 12,
    sourceType: 'module',
  },
  ignorePatterns: ['dist/', 'build/', 'coverage/', 'node_modules/', 'qa/results/'],
  rules: {
    'no-console': process.env.CI ? 'error' : 'warn',
    'prefer-const': 'warn',
  },
};

