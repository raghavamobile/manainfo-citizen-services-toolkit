# MANAINFO Android signing and release

The debug APK is already produced by the Android Build workflow. A Play-ready release must be signed with an upload key controlled by the app owner. Do not commit the keystore or passwords to Git.

## 1. Create the upload key (on the owner's computer)

Install JDK 17, open Terminal / PowerShell, and run:

```bash
keytool -genkeypair -v -keystore manainfo-upload.jks -keyalg RSA -keysize 2048 -validity 10000 -alias manainfo-upload
```

Keep the keystore password, key password, alias and the `manainfo-upload.jks` file in a secure password manager and a separate encrypted backup. Losing the upload key can complicate app updates. Never send passwords in chat or commit the file.

## 2. Add GitHub Actions secrets

In the GitHub repository, open Settings → Secrets and variables → Actions → New repository secret. Add:

- `ANDROID_KEYSTORE_BASE64`: base64 encoding of the complete JKS file. Linux/macOS: `base64 -w 0 manainfo-upload.jks` (on macOS use `base64 manainfo-upload.jks | tr -d '\\n'`). Windows PowerShell: `[Convert]::ToBase64String([IO.File]::ReadAllBytes("manainfo-upload.jks"))`.
- `ANDROID_KEYSTORE_PASSWORD`: keystore password.
- `ANDROID_KEY_ALIAS`: `manainfo-upload` (or the alias chosen above).
- `ANDROID_KEY_PASSWORD`: key password.

Do not paste any of these values into issues, pull requests, source files or chat.

## 3. Build signed release outputs

After all four secrets are saved, open Actions → MANAINFO Signed Android Release → Run workflow. The workflow produces a signed release APK and Android App Bundle (AAB) as the `manainfo-signed-release` artifact.

The debug APK is for device testing only. Do not upload a debug APK to Google Play.

## 4. Before public release

- Install and test the signed APK on real Android devices.
- Confirm the privacy policy accurately describes the app and website integrations.
- Prepare store icon, feature graphic and screenshots.
- Complete Play Console declarations truthfully, including Data safety, ads, target audience and content rating.
- Upload the AAB and follow the testing / production access requirements displayed by Play Console.

Package: `com.manainfo.app`  
Version currently configured: `1.0.0` / versionCode `1`.
