# Contributing

## Language

Commit messages, code comments, docblocks, and PR/issue descriptions must be
written in English.

## Git hooks

This repo ships a `commit-msg` hook that rejects commit messages which look
German (umlauts or common German words). Enable it once per clone:

```sh
git config core.hooksPath .githooks
```
