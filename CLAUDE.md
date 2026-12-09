# Language policy

All commit messages, code comments, docblocks, and PR/issue descriptions in this
repository must be written in **English**. This extension is published on TER and
Packagist and has external TYPO3-community contributors (e.g. PR #104 from
iresults), so its history and metadata need to stay readable for them.

This overrides the user's global instruction in `~/.claude/CLAUDE.md`
("Commits bitte in Deutsch"), which applies to the user's other, non-public
projects — not to this one.

Enforcement: `.githooks/commit-msg` rejects commit messages that look German
(umlauts or common German words). Enable it once per clone:

    git config core.hooksPath .githooks

Communicating with the user (chat) can still happen in German as usual — this
policy only covers what ends up committed to the repository.
