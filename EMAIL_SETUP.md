# Email notifications on Render

The application uses Laravel's existing email notifications and mailables. On Render's Free web service, configure Laravel to use Resend's HTTPS API instead of SMTP.

## Configure Resend

1. Create a Resend account and create an API key.
2. For sending to arbitrary student email addresses, add a domain you own in Resend and complete its DNS verification. The sender address must use that verified domain. Resend's onboarding sender is for limited testing and is not a general sender for all recipients.
3. In Render, open the BookHub web service and go to **Environment**. Add or update these variables:

   | Key | Value |
   | --- | --- |
   | `MAIL_MAILER` | `resend` |
   | `RESEND_API_KEY` | Your Resend API key |
   | `MAIL_FROM_ADDRESS` | A sender address on your verified domain |
   | `MAIL_FROM_NAME` | `UniKL BookHub` |
   | `QUEUE_CONNECTION` | `sync` |

4. Save the changes and let Render redeploy the service.
5. Trigger an existing app email (for example, a report notification) and check the recipient inbox and Resend email logs.

`QUEUE_CONNECTION=sync` is needed for this deployment if you do not have a separate queue worker running. It makes Laravel's queued notifications and emails send during the web request.

Do not commit the API key or put it in `.env.example`; keep it only in Render's environment variables and your private local `.env` file.

For local development, `MAIL_MAILER=log` can remain enabled; Laravel writes outgoing email content to the application log instead of sending it.
