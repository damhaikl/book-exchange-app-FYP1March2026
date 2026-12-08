# Persistent book image storage with Cloudinary

BookHub continues to run on Render and use Aiven for its database. When `CLOUDINARY_URL` is configured, new book covers and manually uploaded Exchange offer images are uploaded to Cloudinary; the database stores their HTTPS delivery URL. Existing relative image paths continue to use Laravel's local public storage.

## Configure Cloudinary

1. Create a Cloudinary account and open **Console → Settings → API Keys**.
2. Copy the `CLOUDINARY_URL` value. It contains the cloud name, API key, and API secret.
3. Add that value to your private local `.env` file:

   ```dotenv
   CLOUDINARY_URL=cloudinary://api_key:api_secret@cloud_name
   ```

4. Keep the value private. Do not paste it into chat, screenshots, or GitHub. For the deployed app, add it as a secret environment variable in Render.

If `CLOUDINARY_URL` is empty in local development, new uploads continue to use local `storage/app/public`. Set it in Render to make deployed uploads persistent.

## Deploy the code

Commit and push the project changes, then let Render build the Composer dependencies from `composer.lock`. Add `CLOUDINARY_URL` to Render before testing a new book upload. Newly uploaded covers should display from their Cloudinary HTTPS URLs after a Render restart or redeploy.

Images already stored only on Render's temporary filesystem are not automatically copied by this change. If an old image still exists, upload it again after configuring Cloudinary; images already lost from Render need to be re-uploaded from their source file.
