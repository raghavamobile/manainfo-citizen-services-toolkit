# MANAINFO Android App

Native Android application for https://manainfo.com.

## Features in this starter release
- Telugu / English interface toggle
- Citizen-services, schemes, land/property, finance, tax, livestock, technology and study categories
- Latest articles loaded from the public WordPress REST API
- Article search through the WordPress REST API
- Opens MANAINFO pages and linked HTTP/HTTPS resources inside the app WebView (does not launch Chrome for web links)
- In-app back, forward, home, refresh and site search controls
- Independent-information-site disclaimer

## Build
Requirements: Android Studio, JDK 17, Android SDK 36, Gradle 8.11.1+.

Open this `mobile-app` directory in Android Studio and run the `app` configuration, or from this directory run:

```bash
gradle :app:assembleDebug
```

APK output:
`app/build/outputs/apk/debug/app-debug.apk`

Application ID: `com.manainfo.app`  
Version: `1.0.0` (versionCode 1)

## Release signing
See [RELEASE-SIGNING.md](RELEASE-SIGNING.md) for the secure owner-managed upload-key setup and signed APK/AAB workflow. Never commit signing material.

## Important release steps
1. Confirm the final application name, icon, screenshots and privacy policy.
2. Test on physical Android devices and slow/mobile networks.
3. Add a production signing key in a secure release environment. Never commit keystore files or passwords.
4. Build a signed Android App Bundle (AAB) for Google Play.
5. Complete Play Console Data safety, content rating, target audience and app-access declarations truthfully.
6. Publish only after owner approval and Google Play review.

The current source is a functional Android app build, not yet a signed Play Store release. Push notifications, offline article storage, analytics, and a custom in-app PDF reader are planned follow-up features. The app requests Internet access only and does not ask users for Aadhaar, OTP, banking credentials or other sensitive personal data.

## Content and API
Public articles use the WordPress REST API at `/wp-json/wp/v2/posts`. If the site disables public REST API access, the feed will show a connection error until the site's administrator enables the public posts endpoint. Category links point to MANAINFO pages; update their destinations if the website's URL structure changes.

MANAINFO is an independent information resource and is not a government website.
