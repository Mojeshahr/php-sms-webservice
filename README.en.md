<div align="center">

<a href="https://payam-resan.com">
  <img src=".github/assets/logo.svg" width="64" height="64" alt="Payam Resan">
</a>

<h1>PHP examples for the Payam Resan SMS web service</h1>

Connect to the <a href="https://payam-resan.com"><b>Payam Resan SMS panel</b></a> from PHP<br>
one runnable file per API method, no dependencies

[![API](https://img.shields.io/badge/API-V3%20%26%20V4-0a7cbd)](https://payam-resan.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://php.net)
[![Dependencies](https://img.shields.io/badge/dependencies-none-2ea44f)](#quick-start-v3)
[![License](https://img.shields.io/badge/license-MIT-6e7781)](LICENSE)

<a href="README.md">فارسی</a> · <b>English</b>

</div>

<sub>Looking for another language? The same examples exist for the other
languages at [github.com/Mojeshahr](https://github.com/Mojeshahr).</sub>

---

## Quick start (V3)

```bash
git clone https://github.com/Mojeshahr/php-sms-webservice.git
cd php-sms-webservice
cp .env.example .env
```

Open `.env` and put in the API key and sender line from your account panel:

```ini
PAYAM_RESAN_API_KEY=123456-XXXXXXXXXXXXXXX
PAYAM_RESAN_SENDER=30004040
```

Each V3 example sets `$baseUrl` to `https://www.payam-resan.com/api/V3` directly.
To test without sending SMS or spending credit, change that URL in the example
to `https://www.payam-resan.com/api/V3SandBox`.

The examples do not load `.env` automatically. Export its values in the same
terminal before running an example:

```bash
set -a
. ./.env
set +a
```

Test the connection first. This method sends nothing and costs no credit:

```bash
php examples/v3/account-info.php
```

If it prints your balance and active sender lines, the connection works.
Before running the following command, replace the example's sample recipients
and text: it sends real messages and spends credit at the production URL.

```bash
php examples/v3/send.php
```

**Requires** PHP 7.4 or later with the cURL extension. Nothing else.

---

## Which V3 method do I want

| If you want to… | Use |
|---|---|
| just send one message, quickly | `Send` |
| send the same text to several people and track each one | `SendBulk` |
| send a different text to each recipient | `SendMultiple` |
| send a one-time password or any approved template | `SendTokenSingle` |
| send a template with semicolon-separated values | `SendTokenSingleConcatParam` |
| send one template to several people with different values | `SendTokenMulti` |

For production sending, `SendBulk` is the best choice: it keeps the API key out
of the URL and accepts your own tracking id for every recipient.

---

## The V3 methods

| Example | Service method | What it does |
|---|---|---|
| [account-info.php](examples/v3/account-info.php) | `AccountInfo` | Balance and active sender lines |
| [send.php](examples/v3/send.php) | `Send` | One text to one or more numbers, over GET |
| [send-bulk.php](examples/v3/send-bulk.php) | `SendBulk` | One text to many recipients, with tracking ids |
| [send-multiple.php](examples/v3/send-multiple.php) | `SendMultiple` | A different text per recipient |
| [send-token-single.php](examples/v3/send-token-single.php) | `SendTokenSingle` | Send a template to one number |
| [send-token-single-get.php](examples/v3/send-token-single-get.php) | `SendTokenSingle` | The same, over GET |
| [send-token-single-concat-param.php](examples/v3/send-token-single-concat-param.php) | `SendTokenSingleConcatParam` | Send a template with its parameters in one string |
| [send-token-single-concat-param-get.php](examples/v3/send-token-single-concat-param-get.php) | `SendTokenSingleConcatParam` | The same, over GET |
| [send-token-multi.php](examples/v3/send-token-multi.php) | `SendTokenMulti` | One template, many recipients |
| [token-list.php](examples/v3/token-list.php) | `TokenList` | Your templates and their approval status |
| [status-by-id.php](examples/v3/status-by-id.php) | `StatusById` | Delivery status by the service's id |
| [status-by-user-trace-id.php](examples/v3/status-by-user-trace-id.php) | `StatusByUserTraceId` | Delivery status by your own id |
| [get-inbox.php](examples/v3/get-inbox.php) | `GetInbox` | Messages people sent to your lines |

`SendTokenSingleConcatParam` sends the template values in one `p` string,
separated by `;` in placeholder order, instead of individual `p1` to `p10`
fields. The examples use `BARCODE-AAA;شیراز` for placeholders `{1}` and `{2}`
of the `postcode` template.

---

## V4 examples

The 26 standalone examples in [examples/v4/](examples/v4/) follow the
[V4 specification at `37e36b4`](https://github.com/Mojeshahr/sms-webservice-spec/tree/37e36b4/specs/v4).
V3 examples remain available alongside them. Each V4 example hardcodes the production
base URL `https://www.payam-resan.com/uapi/v4`, without a trailing slash.
After exporting your environment variables as above, check your key and connection
with this read-only operation before sending:

```bash
php examples/v4/get-account-info.php
```

For template operations, set `PAYAM_RESAN_TEMPLATE_KEY` to an approved template key
from `GetToken`. Set `PAYAM_RESAN_GROUP_ID` to an existing phonebook group id for
contact changes, and `PAYAM_RESAN_CAMPAIGN_ID` to a campaign id for finalization or
reports. These optional settings are listed in [.env.example](.env.example).
Adapt each example's sample recipients and values before running it in production;
phonebook operations change account data, and send/finalize/submit operations can
send messages and spend credit.

| Example | HTTP and path | What it does |
|---|---|---|
| [get-account-info.php](examples/v4/get-account-info.php) | `POST /GetAccountInfo` | Balance and allowed sender lines |
| [send.php](examples/v4/send.php) | `POST /Send` | One text to recipients with tracking ids |
| [send-bulk.php](examples/v4/send-bulk.php) | `POST /SendBulk` | One text to many recipients |
| [send-multiple.php](examples/v4/send-multiple.php) | `POST /SendMultiple` | A different text per recipient |
| [send-otp.php](examples/v4/send-otp.php) | `POST /SendOtp` | A 4–8 digit SMS code without a dedicated template |
| [send-voice-otp.php](examples/v4/send-voice-otp.php) | `POST /SendVoiceOtp` | A 4–8 digit code by voice; also accepts landlines |
| [send-token-multi.php](examples/v4/send-token-multi.php) | `POST /SendTokenMulti` | One approved template to several recipients |
| [send-token-single.php](examples/v4/send-token-single.php) | `POST /SendTokenSingle` | A template with individual parameters |
| [send-token-single-get.php](examples/v4/send-token-single-get.php) | `GET /SendTokenSingle` | The same, with query parameters |
| [send-token-single-concat-param.php](examples/v4/send-token-single-concat-param.php) | `POST /SendTokenSingleConcatParam` | A template with semicolon-separated parameters |
| [send-token-single-concat-param-get.php](examples/v4/send-token-single-concat-param-get.php) | `GET /SendTokenSingleConcatParam` | The same, with query parameters |
| [get-token.php](examples/v4/get-token.php) | `POST /GetToken` | Templates and approval statuses; does not generate a login token |
| [status-by-id.php](examples/v4/status-by-id.php) | `POST /StatusById` | Delivery status by message ids |
| [status-by-user-trace-id.php](examples/v4/status-by-user-trace-id.php) | `POST /StatusByUserTraceId` | Delivery status by your tracking ids |
| [get-inbox.php](examples/v4/get-inbox.php) | `POST /GetInbox` | Unread messages; returned messages are marked read |
| [phonebook-groups.php](examples/v4/phonebook-groups.php) | `POST /phonebook/groups` | List phonebook groups |
| [phonebook-group.php](examples/v4/phonebook-group.php) | `POST /phonebook/group` | Create a group |
| [phonebook-group-with-contacts.php](examples/v4/phonebook-group-with-contacts.php) | `POST /phonebook/group-with-contacts` | Create a group with contacts |
| [phonebook-contacts.php](examples/v4/phonebook-contacts.php) | `POST /phonebook/contacts` | Add or update group contacts |
| [phonebook-contacts-remove.php](examples/v4/phonebook-contacts-remove.php) | `POST /phonebook/contacts/remove` | Remove group contacts |
| [campaign-draft.php](examples/v4/campaign-draft.php) | `POST /campaign/draft` | Create a draft and cost estimate without sending |
| [campaign-draft-finalize.php](examples/v4/campaign-draft-finalize.php) | `POST /campaign/draft/finalize` | Finalize a draft for sending |
| [campaign-submit.php](examples/v4/campaign-submit.php) | `POST /campaign/submit` | Create and finalize a campaign in one request |
| [campaign-get.php](examples/v4/campaign-get.php) | `POST /campaign/get` | Campaign progress and costs |
| [campaign-search.php](examples/v4/campaign-search.php) | `POST /campaign/search` | Search campaigns, one page at a time |
| [campaign-recipients.php](examples/v4/campaign-recipients.php) | `POST /campaign/recipients` | Campaign recipients and their statuses, one page at a time |

In V4, `Send` and `SendBulk` both use POST and the same `SendBulkRequest` and
response schemas. Both accept multiple recipients with individual tracking ids;
the spec documents no behavioral difference beyond their endpoint paths.
Do not apply V3's GET-versus-POST distinction to V4.

Phonebook contacts are matched by `mobile`. `phonebook/contacts` updates an
existing number's details or adds a new number; replacing the number itself
requires adding the new contact and removing the old one. Check that the addition
succeeded before removing the old contact. `phonebook/groups` returns group
metadata and counts, not contact details; the spec has no contact-list endpoint.

**V4 field names and types matter.** POST JSON uses `apiKey`, `templateKey`,
`destination`, `p1`–`p10` or `p`; the two GET variants use `ApiKey`, `TemplateKey`,
`Destination`, `P1`–`P10` or `P`. Prefer POST to keep secrets out of URLs.
Decode JSON to arrays and validate it before reading `success`, `errorCode`,
`error`, `moreInfo` and `result`. HTTP `200` alone does not mean success;
HTTP `429` and other HTTP errors may lack that envelope. API error `20`
(`OtpApiLimitReached`) means the account's separate daily/nightly OTP quota is
exhausted; it is different from HTTP `429` request throttling.

Keep message, tracking, group and campaign ids as strings throughout, including
the `ids` and `userTraceIds` arrays in status requests. Use `userTraceId` where
supported and check `StatusByUserTraceId` after an uncertain outcome before
resending. The two single-template methods have no tracking-id input;
`SendTokenMulti` accepts one for each recipient. Template `status` values are
`1` pending, `2` approved, `3` rejected and `4` permanently rejected. The inbox
sender field is `from` (V3 uses `Form`); persist returned messages in a background
job because `GetInbox` marks them read.

V4 timestamps are Tehran local time (`UTC+03:30`) without `Z` or an offset.
Use `YYYY-MM-DDTHH:mm:ss` with optional fractional seconds for `date-time-local`
fields; inbox `time` uses `yyyy-MM-dd HH:mm:ss`. Campaign `sendTime: null` means
send immediately. A failed draft finalization retains the draft; a failed
`campaign/submit` deletes it. Campaign search and recipients use `page: 1`
through `totalPages`, returning `items` and `totalCount`; the server sets page
size. Wait for `recipientsSeeded: true` before requesting recipients. Campaign
recipient statuses have their own code table, separate from delivery statuses.
Amounts are in rials; `reducedCredit` is deducted credit minus refunded credit.
Campaign `createdAt` is the creation time, not the requested `sendTime`.
Do not infer immediate sending from a missing response `scheduledAt`; check the
campaign status. Completed processing does not mean every recipient received
the message; inspect recipient statuses. Campaign search lists API-created
campaigns, not necessarily all campaigns created in the account panel.

### V4 checks without production sends

Copy the selected V4 example and change only its `$baseUrl` to
`https://www.payam-resan.com/uapi/v4/sandbox`, without a trailing slash. Export
the environment variables required by that example, then run the copy with PHP.
Keep the original production example unchanged.

The sandbox sends no real messages and spends no credit. `SendMultiple` is not
supported there; HTTP `404` or `405` is not a passing test. Other unsuccessful
HTTP responses or missing/invalid response envelopes are failures. Sandbox
checks do not verify the production key, permissions or delivery.

---

## Using the V3 examples in your own project

This is not a Composer package. You have three options.

### 1. Copy the example

Every example is deliberately free of any dependency on this repository, so
copying the file into your project is enough. Define two environment variables
and it runs:

```bash
export PAYAM_RESAN_API_KEY='123456-XXXXXXXXXXXXXXX'
export PAYAM_RESAN_SENDER='30004040'
```

### 2. Take only the request shape

If your project already has an HTTP client, leave the example's cURL layer
behind and copy just the request body and the response check:

```php
use GuzzleHttp\Client;

$http = new Client(['base_uri' => 'https://www.payam-resan.com/api/V3/']);

$response = $http->post('SendBulk', [
    'json' => [
        'ApiKey' => getenv('PAYAM_RESAN_API_KEY'),
        'Sender' => 30004040,
        'Text'   => 'Your verification code is 123456',
        'Recipients' => [
            ['Destination' => 9121112222, 'UserTraceId' => 1001],
        ],
    ],
]);

$body = json_decode((string) $response->getBody(), true, 512, JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR);

if (!is_array($body) || !isset($body['Success']) || !is_bool($body['Success'])) {
    throw new UnexpectedValueException('Invalid web service response');
}

if (! $body['Success']) {
    throw new RuntimeException("SMS not sent: {$body['Error']} (code {$body['ErrorCode']})");
}
```

### 3. Wait

An installable Composer package is planned and will be published in its own
repository. Until then, the two routes above will get you running.

---

## Four V3 things that will save you time

> [!IMPORTANT]
> HTTP `200` alone does not prove success: a normal response can report failure
> through `Success`, with details in `ErrorCode` and `Error`. HTTP `429` and
> other errors may lack the usual envelope; validate JSON before reading fields.

> [!WARNING]
> Do not url-encode the message text yourself. `http_build_query` already does
> it once; encode it beforehand as well and the recipient sees
> `%D8%A7%D8%B3%D8%AA` instead of readable text.

**Recipient numbers carry no leading zero.** Use `9121112222`, or
`989121112222` with the country code. Up to 99 recipients per request.

**Delivery status is not final immediately.** It starts at `0` (queued in the
system) and moves through several steps to `4` (delivered to the handset).
Leave a few minutes between sending and asking.

---

## Keeping the key safe

> [!CAUTION]
> The API key is a secret, like a password. Anyone who has it can spend your
> credit.

- Never write it in code. Put it in `.env`, which is listed in `.gitignore`.
- Never ship it in browser JavaScript or in a compiled mobile app.
- Prefer the `POST` methods for sending. With `GET`, the key travels inside the
  URL and is recorded in web server logs, browser history and the `Referer`
  header.
- If it leaks, revoke it in the panel and issue a new one.

---

## Layout

| Path | What it is |
|---|---|
| `examples/v3/` | One self-contained example per service operation |
| `examples/v4/` | 26 self-contained V4 operation examples |
| `.env.example` | A template for the environment variables |

Versioned directories keep V3 and V4 examples separate.

---

## Documentation and support

The full guide to the web service is at
[docs.payam-resan.com](https://docs.payam-resan.com), and the machine-readable
OpenAPI description is in
[sms-webservice-spec](https://github.com/Mojeshahr/sms-webservice-spec).

Question or bug? [Open an issue](https://github.com/Mojeshahr/php-sms-webservice/issues)
or contact [support](https://payam-resan.com).

## License

Released under the MIT license. Full text in [`LICENSE`](LICENSE).

<br>
<div align="center">
  <sub>
    <img src=".github/assets/logo.svg" width="16" height="16" alt="" align="top">
    &nbsp;<b>Payam Resan SMS Panel - Moje Shahr</b>&nbsp;
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset=".github/assets/mojeshahr-dark.svg">
      <img src=".github/assets/mojeshahr-light.svg" width="16" height="16" alt="" align="top">
    </picture>
  </sub>
  <br>
  <sub>
    <a href="https://payam-resan.com">payam-resan.com</a>
    &nbsp;·&nbsp;
    <a href="https://mojeshahr.ir">mojeshahr.ir</a>
  </sub>
</div>
