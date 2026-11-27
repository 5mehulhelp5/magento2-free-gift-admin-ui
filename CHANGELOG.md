# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-11-27

### Added
- The setting **General › Free Gifts** under **Stores › Configuration › Sales › Free Gift**, per store view: set to No
  for a store view whose carts must never get a free gift, such as one that marketplace orders are imported into.

### Changed
- Requires `hryvinskyi/magento2-free-gift` ^1.1, which reads the new setting.

## [1.0.0] - 2026-11-27

### Added
- The cart price rule action **Free gift for every X spent**, with the field **Free Gift SKUs** on the rule form: one
  or more SKUs separated by commas or new lines, shown again when the rule is opened and cleared to remove them.
- The section **Stores › Configuration › Sales › Free Gift**: how the spent amount is counted (Include Tax, Subtract
  Discounts), the goal in the cart progress bar (enabled, rule, priority, link, initial, progress, achieved and terms
  messages) and the gift line note.
- **Link URL** takes exactly the links the cart progress bar prints, `http://`, `https://` or a path that starts with a
  single `/`, and refuses any other value on save with a message.
