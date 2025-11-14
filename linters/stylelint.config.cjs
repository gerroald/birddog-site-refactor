module.exports = {
  extends: ['stylelint-config-recommended', 'stylelint-config-standard'],
  ignoreFiles: ['dist/**/*.css', 'build/**/*.css', 'coverage/**/*.css'],
  rules: {
    'color-no-invalid-hex': true,
    'no-empty-source': null,
    'selector-max-id': null,
    'max-nesting-depth': [
      3,
      {
        ignore: ['blockless-at-rules'],
      },
    ],
    'selector-class-pattern': null,
    'keyframes-name-pattern': null,
    'alpha-value-notation': null,
    'color-function-notation': null,
    'media-feature-range-notation': null,
    'color-hex-length': null,
    'rule-empty-line-before': null,
    'custom-property-empty-line-before': null,
    'no-descending-specificity': null,
    'shorthand-property-no-redundant-values': null,
    'value-keyword-case': null,
    'declaration-block-single-line-max-declarations': null,
    'property-no-vendor-prefix': null,
    'at-rule-empty-line-before': null,
    'comment-empty-line-before': null,
    'comment-whitespace-inside': null,
    'declaration-empty-line-before': null,
    'font-family-name-quotes': null,
    'declaration-block-no-redundant-longhand-properties': null,
    'at-rule-no-unknown': [
      true,
      {
        ignoreAtRules: ['tailwind', 'apply', 'variants', 'responsive', 'screen', 'layer'],
      },
    ],
    'no-duplicate-selectors': null,
    'selector-not-notation': null,
  },
};

