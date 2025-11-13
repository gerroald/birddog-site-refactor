module.exports = {
  extends: ['stylelint-config-recommended', 'stylelint-config-standard'],
  ignoreFiles: ['dist/**/*.css', 'build/**/*.css', 'coverage/**/*.css'],
  rules: {
    'color-no-invalid-hex': true,
    'no-empty-source': null,
    'selector-max-id': 0,
    'max-nesting-depth': [
      3,
      {
        ignore: ['blockless-at-rules'],
      },
    ],
  },
};

