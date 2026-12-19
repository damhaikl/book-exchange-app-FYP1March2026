# BookHub email notifications with Brevo

BookHub uses Laravel's existing mailables and notification logic. Configure Laravel to use Brevo's HTTPS API transport so email delivery does not depend on outbound SMTP ports.

## Brevo account setup

1. Enable transactional email in Brevo.
2. Add a sender under **Settings → Senders, Domains & Dedicated IPs → Senders** and verify the sender email address.
3. Generate a Brevo API key with **Transactional email: All** permission. Leave unrelated permissions disabled.

Without a domain you own, Brevo may replace a free-provider sender address (such as Gmail) with a Brevo compliance sender. Use this for testing, and expect the visible From address to differ from the address you entered.

## Application setup

Install the Brevo transport dependencies:

```sh
composer install
```

In the private `.env` file, set:

```dotenv
MAIL_MAILER=brevo
BREVO_API_KEY=your_private_brevo_api_key
MAIL_FROM_ADDRESS=your_verified_sender_address
MAIL_FROM_NAME="UniKL MIIT BookHub"
```

Never commit a real API key to GitHub or put it in `.env.example`.

## Render setup

Add the same environment variables to the Render web service's **Environment** page, using the verified Brevo sender and the private API key. Keep `QUEUE_CONNECTION=sync` if no separate queue worker is running. Save changes and let Render redeploy.

Trigger an existing app email (for example, a book report notification), then check Brevo's transactional email logs and the recipient's inbox or spam folder. These are action-based notifications: each email goes to the recipient selected by BookHub's existing notification logic, not to every account indiscriminately.

For local development, `MAIL_MAILER=log` writes generated email content to Laravel's log instead of sending it.
