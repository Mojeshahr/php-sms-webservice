# Contributing

Maintainer notes for this repository: the rules that keep the examples
consistent with the other language repositories and with the documentation site.

If you came here to integrate the service into your own project, read
[AGENTS.md](AGENTS.md) instead. This file is about changing the examples, not using them.

## Two needs this repository must meet

Both of them, not one. A repository that covers only one is unfinished.

1. **A guide to the web service and its methods, in this language.** The reader
   has to learn when each method is useful, what it takes, what it returns and
   where it goes wrong. That is the job of the README and of the doc block at
   the top of every example.

2. **Example code that is ready for real use.** Something the reader can drop
   into their own program, not a snippet that only works on a slide. That means
   error handling, timeouts, reading the key from the environment, and a
   section in the README about using this in your own project.

## Persian text

Follow the wording, spelling and punctuation already in the repository. When
you add a passage or rewrite one, match the surrounding text instead of
bringing your own conventions to it. This covers the README, the comments
inside the code, YAML values, and any string shown to a user.

**The brand name takes a real space, not a ZWNJ:** `پیام رسان`. The joined
form is the common noun for social messaging apps and collides with the brand.

Where the brand is first introduced, use the full phrase
**پنل پیامکی پیام رسان**. That removes the ambiguity.

Every README carries `payam-resan.com` in the footer, written out and linked,
not merely a link sitting on the brand name.

## Two languages, two files

Every repository carries two READMEs and both stay in step:

| File | Language | Direction |
|---|---|---|
| `README.md` | Persian | right to left |
| `README.en.md` | English | left to right |

The English file is named exactly `README.en.md`, in capitals. GitHub renders
only `README.md` on its own, so both files open with a language switch line so
that either one leads to the other:

```
<b>فارسی</b> · <a href="README.en.md">English</a>
```

**The English text is not a literal translation of the Persian.** Same
material, written for a reader who does not know Persian and most likely
arrived from outside Iran. The structure and the section order stay identical,
which is what makes keeping them in step cheap.

The English version needs no `<div dir="rtl">` wrapper.

## Text direction in the Persian README

GitHub applies `dir="auto"` to headings, paragraphs and lists, but **not to
tables**, and its `<article>` wrapper carries no direction. Three rules follow.

**1. Wrap every table in a right-to-left container,** otherwise the columns
stay left to right and the first column lands on the left:

```markdown
<div dir="rtl">

| ستون | ستون |
|---|---|

</div>
```

**2. A code block never goes inside a right-to-left container.** The code ends
up right aligned. Wrap the table only, never a whole section.

**3. A Persian paragraph must not open with a left-to-right character.**
`dir="auto"` takes its direction from the first strong character, so a sentence
that starts with `` `code` `` or an English link renders fully left aligned.
The fix is to rewrite the sentence, not to add markup:

```
✗ `v3` در مسیر عمدی است تا …
✓ بخش `v3` در مسیر عمدی است تا …
```

## Source of truth

Method signatures, field names and code values come from the
`sms-webservice-spec` repository. Never write them from memory or from older
documentation. Where the spec and this repository disagree, the spec is right.

## Rules that do not bend

**No API key is written into any file.** Not in an example, not in a test, not
masked. It belongs in `.env`, and `.env` is in `.gitignore`. The only place a
sample value appears is `.env.example`.

**`https` only.** In the GET methods the key travels inside the URL, so plain
`http` puts it on the wire in the clear.

**The message text is url-encoded once, not twice.** `http_build_query` already
does it. Calling `urlencode()` beforehand makes the recipient see `%D8%A7`.
That bug was in the previous version of this repository and had been copied
into six languages.

**Read the success flag as well as handling transport and HTTP errors.** V3
uses `Success`; V4 uses `success`. HTTP `200` alone does not prove success.
Every V4 operation documents HTTP `429` and `default` error responses, which
may lack the usual JSON envelope. Validate JSON before reading the flag.

**Use the field spelling for the selected version.** The V3 `GetInbox` sender
field is `Form`; V4 uses `from`. Do not carry V3 casing into V4 examples.

## Layout

| Path | What it holds |
|---|---|
| `examples/v3/` | one self-contained file per service operation |
| `examples/v4/` | 26 self-contained operation files, including the two GET variants |

The `v3` in the path is deliberate. A new version means a new
`examples/v<n>/`, with the existing folder left alone.

## Style of the examples

- Every file opens with a doc block saying **when** the method is useful and
  what the alternative is, rather than listing parameters.
- Every file runs on its own and depends on nothing in this repository.
  A reader copies it into their project and it works, which is why the
  cURL call is written out in each one instead of being factored away.
- Errors are checked. An example that ignores the response teaches the wrong
  thing.
- Comments in Persian, field names in English and spelled exactly as the
  service spells them.
- PHPCS uses `phpcs.xml.dist`: PSR-12 with short arrays (`[]`). These are
  standalone PHP scripts; WordPress standards do not apply.
- Keep the extraction markers exactly `// docs:start` and `// docs:end`.
- Inside those markers, hardcode the production base URL in each example:
  `https://www.payam-resan.com/api/V3` for V3 or
  `https://www.payam-resan.com/uapi/v4` for V4, then append the exact operation
  path from the spec, including lowercase phonebook/campaign paths. Keep GET
  parameters in `http_build_query()` and omit the trailing slash from `$baseUrl`.

## V4 contract and checks

Use [the V4 spec at source commit `37e36b4`](https://github.com/Mojeshahr/sms-webservice-spec/tree/37e36b4/specs/v4)
for this implementation. Preserve the V3 examples.

- JSON fields use `apiKey`, `templateKey`, `p1`–`p10` or `p`; the two GET
  variants use `ApiKey`, `TemplateKey`, `P1`–`P10` or `P`. The response fields
  are `success`, `errorCode`, `error`, `moreInfo` and `result`.
- Message, tracking, group and campaign ids stay strings, including status
  request arrays. Never cast them to integers.
- `Send` and `SendBulk` have the same documented POST request and response
  schemas. Do not invent a single-recipient restriction or carry V3's GET
  distinction into V4.
- `SendOtp` and `SendVoiceOtp` accept 4–8 digit codes without a dedicated
  template. API error `20` is the daily/nightly OTP quota, separate from HTTP
  `429` request throttling. Template statuses are `1` pending, `2` approved,
  `3` rejected and `4` permanently rejected.
- Timestamps are Tehran local time (`UTC+03:30`) without `Z` or an offset:
  `YYYY-MM-DDTHH:mm:ss` with optional fractional seconds for `date-time-local`;
  inbox `time` uses `yyyy-MM-dd HH:mm:ss`.
- Campaign pages start at `page: 1` and continue through `totalPages`;
  recipients are available after `recipientsSeeded: true`. Campaign recipient
  statuses use a separate code table from message delivery statuses.
- For sandbox checks, copy the selected example and change only its `$baseUrl`
  to `https://www.payam-resan.com/uapi/v4/sandbox`, without a trailing slash.
  Keep the original production example unchanged. `SendMultiple` is not
  supported in the sandbox; HTTP `404`/`405` is not a passing test. Other
  unsuccessful HTTP responses or missing/invalid envelopes are failures.
  Sandbox results do not prove production key validity or live delivery.

## Before every commit

```bash
phpcs
for f in examples/v3/*.php examples/v4/*.php; do php -l "$f"; done
```

Do not run the production sending examples as tests.

Run PHPCS from the repository root so it discovers `phpcs.xml.dist`. Configure
editor integrations to use that ruleset too; an explicit `WordPress` setting
overrides automatic discovery. For the PHP Sniffer extension, use
`"phpSniffer.standard": ""` when this repository is opened as a workspace.

## Git

Semantic messages, `type(scope): subject`, with no explanatory body and no
mention of any tool or assistant. Do not commit without explicit approval.
