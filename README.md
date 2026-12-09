# Newsletter Subscribe for TYPO3

-   Subscribe and unsubscribe for newsletters for TYPO3 13.4 LTS and 14.3
-   Depends on tt_address
-   Scheduler task to delete unconfirmed subscribers after a while (since v3.1.0)

## What does it do?

-   Provides a plugin to double optin subscribe
-   Provides a plugin to double optin unsubscribe
-   Provides field in tt_address to generate unsubscribe link in direct_mail mailings
-   Unsubscribing soft-deletes the `tt_address` record (TYPO3's standard `deleted` flag) instead of removing it; use TYPO3 core's "Table Garbage Collection" Scheduler Task if you want to purge soft-deleted records permanently

## Breaking: TYPO3 14 support

Support for TYPO3 12.4 was dropped; 13.4 LTS and 14.3 LTS are supported instead.

TYPO3 14 removed the `list_type` plugin subtype mechanism entirely. Both plugins are now registered as proper `CType`s (`newslettersubscribe_subscribe` / `newslettersubscribe_unsubscribe`) instead of `CType=list` with a `list_type` subtype - this is the TYPO3-recommended approach and has been available since TYPO3 12/13 already.

If you already have this extension's plugins placed on pages, an **Upgrade Wizard** ("Migrate 'Newsletter Subscribe' plugins to content elements.") runs once in the Install Tool and migrates existing `tt_content` records (and `be_groups` permissions referencing the old `list_type`) automatically. No manual action is needed beyond running the upgrade wizard as usual.

## Breaking in 5.0

-   If you use the default templates and styles you have to add the class `form-input` to input fields and `form-checkbox` to the checkboxes. The former approach overrode the appearance of every checkbox on pages where the static template of this extension was included.

## Using custom templates

The form template can be fully replaced via `plugin.tx_newsletter_subscribe.view.templateRootPath` (resp. `partialRootPath` / `layoutRootPath`). The default template lives at [Resources/Private/Templates/Subscribe/ShowForm.html](Resources/Private/Templates/Subscribe/ShowForm.html) and is intentionally minimal — if you copy it instead of extending it, make sure to keep the following parts, otherwise form submission and the spambot protection will break:

-   A `<button type="submit">` (resp. `<f:form.button type="submit">`), otherwise the form cannot be submitted. The default template uses `id="NewsletterSubscribeSubmit"` — this id is used by [Resources/Private/JavaScript/NewsletterSubscribe.js](Resources/Private/JavaScript/NewsletterSubscribe.js) as an anchor to insert the "I am not a spambot" checkbox right before it. If the button or the id is missing, the script logs an error and the checkbox does not appear.
-   The `<div id="iAmNotASpamBotContainer" ...>` element with its `data-*` attributes, which the JavaScript uses to read the translations and the expected value for the spambot checkbox.
-   The hidden field `<input type="hidden" name="formToken" ...>`.
-   `<f:form object="{subscription}" ...>` wrapping the whole form, since the fields are bound via the `subscription` object.

## Install

-   Install via extension manager or
-   Install via composer
-   Include the TypoScript, either
    -   as site set (TYPO3 13.1+, recommended for new installations): add `zwo3/newsletter-subscribe` to the `dependencies` of your site configuration, see [Site set](#site-set), or
    -   as static template "Subscribe" in your TypoScript template (the classic way, still fully supported)

### Site set

The extension ships the site set `zwo3/newsletter-subscribe`. It contains the TypoScript setup and constants (the same files the static template uses) and, from TYPO3 14.1 on, the [route enhancer](#route-enhancer-for-nicer-links-in-subscriber-mails). Add it in the site configuration (`config/sites/<site>/config.yaml`) or via *Site Management > Sites > Edit > Sets*:

```yaml
dependencies:
  - zwo3/newsletter-subscribe
```

-   The static template keeps working. Installations that include it need no changes. Including both set and static template is harmless (the same configuration is loaded twice), but not necessary.
-   Constants can be set as before in the constant editor / the constants of your TypoScript template.
-   If the root TypoScript template of your site has "Clear Constants" / "Clear Setup" enabled, TYPO3 discards everything loaded before it, including the TypoScript of site sets. In this case disable the clear flags or keep using the static template.
-   The page TSconfig (new content element wizard entries) is not part of the set: TYPO3 loads `Configuration/page.tsconfig` of every installed extension globally, so it works with both approaches without further action.

## Configuration

| Parameter | Description | Type, Validation | Default |
| --- | --- | --- | --- |
| dataProtectionPage | Uid of page with information about the data protection policy | integer | 1 |
| adminEmail | Email address in admin notification mails | string, email, mandatory | admin.name@domain.tld |
| adminName | Name in admin notification mails | string | Your admin name |
| senderEmail | Email address in confirmation mails | string, email, mandatory | noreply@domain.tld |
| senderName | Name in confirmation mails | string | Your sender name |
| newsletterName | Title of the newsletter / subscription list | string | Newsletter |
| showFields | Additional fields to show in subscription form (gender,firstName,lastName,company). email and dataProtection are always shown. | string | null |
| subscribePageUid | Uid of page with subscription form. Used for links in templates and mails. | string | null |
| useSimpleSpamPrevention (Extension Configuration) | whether there should be a simple spam preventition using javascript and session (with **session cookie**) | bool | 1 |
| spamTimeout | time in seconds to wait before form gets rendered again if spam check fails | int | 5 |
| useHCaptcha | whether hCaptcha (https://www.hcaptcha.com/) should be used, needs further configuration | bool | 0 |
| hCaptchaSiteKey | hCaptcha site key, only if hCaptcha is used | string | 10000000-ffff-ffff-ffff-000000000001 |
| hCaptchaSecretKey | hCaptcha secret key, only if hCaptcha is used | string | 0x0000000000000000000000000000000000000000 |
| sendAdminInfo | whether the admin should get an info mail on every confirmation | bool | 0 |
| sendPageNotFoundOnInvalidConfirmation | whether a 404 is thrown, when an invilid confirmation link is clicked. Otherwise a hint is shown (already confirmed?). This option is new in 6.1 | bool | 1 |
| multipleConfirmation | allow processing confirmation links without checking if the subscription is already confirmed. This option is new in 7.1.0 | bool | 1 |
| mailTemplateRootPath | path to the mail templates, root for different languages (e.g. en, de, dk) | string | EXT:newsletter_subscribe/Resources/Private/Templates/Mail/ |
| mailLayoutRootPath | path to the mail layouts used from the templates | string | EXT:core/Resources/Private/Layouts/ |
| mailUseTypo3StandardTemplate | whether TYPO3's standard mail template/layout (`SystemEmail`, as configured in the installation under `mailLayoutRootPath`) should be used to wrap the extension's mail texts, instead of the extension's own bare templates. Changes the look of subscription mails, so it defaults to the previous behaviour; enable it to get TYPO3's standard mail look (header, footer, dark mode, ...) instead. | bool | 0 |
| overrideFlexformSettingsIfEmpty | Fields, which should be overridden from typosrcipt if left blank in the flexform (like in tx_news, thx to Georg Ringer!). | string | adminEmail, adminName, subscribePageUid, mailTemplateRootPath, dataProtectionPage, adminName, showFields, newsletterName |

## Route enhancer (for nicer links in subscriber mails)

Without a route enhancer the confirm and unsubscribe links in subscriber mails and in direct_mail mailings (`/page/unsubscribe/<hash>/<uid>`) are not resolved and result in a 404.

### TYPO3 14.1+: include the site set

The [site set](#site-set) `zwo3/newsletter-subscribe` contains the route enhancer, so adding the set to the `dependencies` of your site configuration is all you need to do.

The enhancer is registered as `NewsletterSubscribe`. Route enhancers of the site itself take precedence over those of a set, so a manually defined enhancer with the same identifier overrides the preset. If you configured the enhancer manually before (see below), remove it when switching to the set.

### TYPO3 13.4: site config

Site sets do not support route enhancers in TYPO3 13.4. Add the following to the site configuration (`config/sites/<site>/config.yaml`) instead (this is the same configuration the set contains):

```yaml
routeEnhancers:
  NewsletterSubscribe:
    type: Extbase
    extension: NewsletterSubscribe
    plugin: Subscribe
    routes:
      -
        routePath: '/confirm/create'
        _controller: 'Subscribe::createConfirmation'
      -
        routePath: '/confirm/{confirm}/{uid}'
        _controller: 'Subscribe::doConfirm'
        _arguments:
          confirm: subscriptionHash
          uid: uid
      -
        routePath: '/unsubscribe/{unsubscribe}/{uid}'
        _controller: 'Subscribe::unsubscribe'
        _arguments:
          unsubscribe: subscriptionHash
          uid: uid
```

## Unsubscribe link in direct_mail

1.  First add the field subscription_hash to the fields of direct mail in the extension configuration of direct mail: ![direct mail configuration](https://github.com/Gregor-Agnes/newsletter_subscribe/blob/master/Resources/Public/images/ExtManDirectMail1.png)
2.  Add the link in your mail template:  
    `<a href="http://www.domain.tld/page/unsubscribe/###USER_subscription_hash###/###USER_uid###">unsubscribe</a>` where this `unsubscribe/###USER_subscription_hash###/###USER_uid###"` is the important part.  
    Note: The subscribe plugin must be inserted on the page "page" in that url.

## Salutation in direct_mail

1.  Add 'salutation' field (see above 'subscription_hash')
2.  Add ###USER_salutation### on the page

## Scheduler Tasks / Console Commands

There are scheduler tasks / console commands available to fill empty database fields in `tt_address`:

-   `newslettersubscribe:fillsalutation`  
    Updates the salutation field based on the sys_language_uid and gender fields of the tt_address records. The salutation can be configured via TypoScript.
-   `newslettersubscribe:fillsubscriptionhash`  
    Updates the subscription_hash field. This is especially handy if there are subscriptions added manually in the TYPO3 backend or you have legacy data in tt_address. The subscription_hash is necessary for the unsubscribe link in direct_mail to work.

## Testing

Unit and functional tests (TYPO3 Testing Framework) live in `Tests/`. Run them locally (e.g. inside `ddev ssh`):

```
composer install
composer test:unit
composer test:functional
```

Functional tests need a reachable database, configured via the `typo3DatabaseDriver`/`-Host`/`-Name`/`-Username`/`-Password` environment variables (see the TYPO3 Testing Framework docs).

To check compatibility with both supported TYPO3 versions locally, use the matrix helper script, which temporarily re-requires `typo3/cms-core` at the given version and runs the suite:

```
Build/Scripts/runTests.sh -t 13.4 -s all
Build/Scripts/runTests.sh -t 14.3 -s all
```

This project is deployed manually via ssh/rsync; there is no CI/CD pipeline. The script above is for local/manual verification only.

### Inspecting a test run yourself

This ddev project (`newsletter-subscribe-test`) only hosts the bare extension for running the automated test suite - there is no installed TYPO3 backend/frontend to click through (the database is empty outside of a test run; functional tests build a throwaway TYPO3 instance under `public/typo3temp/var/tests/functional-<hash>/`, import the CSV fixtures from `Tests/Functional/Fixtures/`, and tear it down again afterwards). "Looking in yourself" therefore means re-running the same commands, not opening a URL in a browser:

```
ddev ssh
composer show typo3/cms-core      # which TYPO3 core version is currently resolved
Build/Scripts/runTests.sh -t 13.4 -s all
Build/Scripts/runTests.sh -t 14.3 -s all
```

`ddev describe` shows the project's URLs and database credentials (`db`/`db` or `root`/`root` on `127.0.0.1`, port varies per start - see `ddev describe` output) if you want to connect a database GUI to a leftover test database. If a test run leaves a `public/typo3temp/var/tests/functional-*` directory behind (a crashed run skips the teardown), you can inspect its `typo3conf/system/settings.php` and database directly; these directories are safe to delete otherwise.