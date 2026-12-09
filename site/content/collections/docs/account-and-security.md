---
id: 1b7fa346-09ab-40fd-b8c2-4922b22b5777
blueprint: doc
title: 'Account and security'
description: 'Change your name, email, or password, add two-factor authentication or a passkey, pick a theme, or delete your account.'
icon: shield-check
color: gray
group: people
platforms:
  - web
  - mobile
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Everything here lives in '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ', in your account menu at the bottom of the sidebar.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Profile and email'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open '
      -
        type: text
        text: 'Settings → Profile'
        marks:
          -
            type: bold
      -
        type: text
        text: ', change your '
      -
        type: text
        text: Name
        marks:
          -
            type: bold
      -
        type: text
        text: ' or '
      -
        type: text
        text: Email
        marks:
          -
            type: bold
      -
        type: text
        text: ', and select '
      -
        type: text
        text: Save
        marks:
          -
            type: bold
      -
        type: text
        text: .
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If you change your email, SunnyHome sends a link to the new address. Open it to confirm the change.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Change your password'
  -
    type: orderedList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Open '
              -
                type: text
                text: 'Settings → Security'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Enter your '
              -
                type: text
                text: 'Current password'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'New password'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and '
              -
                type: text
                text: 'Confirm password'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Select '
              -
                type: text
                text: Save
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
  -
    type: set
    attrs:
      id: RdDg3VFf
      values:
        type: callout
        kind: important
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Changing your password signs you out everywhere else: other browsers, the mobile app, HTTP API tokens, and connected AI assistants. Only the browser you're using stays signed in."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Two-factor authentication (2FA)'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'With two-factor authentication on, signing in with your password also asks for a six-digit code from an authenticator app, like 1Password, Authy, Google Authenticator, or Apple Passwords.'
  -
    type: orderedList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Open '
              -
                type: text
                text: 'Settings → Security'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Under '
              -
                type: text
                text: 'Two-factor authentication'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', select '
              -
                type: text
                text: 'Enable 2FA'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Scan the QR code with your authenticator app, or type in the setup key.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Enter the six-digit code from the app.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Then save your recovery codes somewhere safe, like a password manager. Each one gets you in once if you lose your authenticator app. You can make new ones with '
      -
        type: text
        text: 'Regenerate Codes'
        marks:
          -
            type: bold
      -
        type: text
        text: ', or turn 2FA off with '
      -
        type: text
        text: 'Disable 2FA'
        marks:
          -
            type: bold
      -
        type: text
        text: ', in the same place.'
  -
    type: set
    attrs:
      id: m7WMvyBt
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'The mobile app asks for your authenticator code or a recovery code when you sign in. To turn 2FA on or off, or to get new recovery codes, use the web app.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: Passkeys
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A passkey lets you sign in to the web app without a password, using Face ID, Touch ID, Windows Hello, or a security key.'
  -
    type: orderedList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Open '
              -
                type: text
                text: 'Settings → Security'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Under '
              -
                type: text
                text: Passkeys
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', select '
              -
                type: text
                text: 'Add passkey'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Give it a '
              -
                type: text
                text: 'Passkey name'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " you'll recognize, like "
              -
                type: text
                text: 'MacBook Pro'
                marks:
                  -
                    type: code
              -
                type: text
                text: ' or '
              -
                type: text
                text: iPhone
                marks:
                  -
                    type: code
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Select '
              -
                type: text
                text: 'Register passkey'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " and follow your browser's prompt."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Each passkey shows when you added it and when you last used it. To remove one, select the trash button beside it and confirm '
      -
        type: text
        text: 'Remove passkey'
        marks:
          -
            type: bold
      -
        type: text
        text: .
  -
    type: paragraph
    content:
      -
        type: text
        text: "If your browser can't use passkeys, the Security page tells you."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: Appearance
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open '
      -
        type: text
        text: 'Settings → Appearance'
        marks:
          -
            type: bold
      -
        type: text
        text: ' and choose '
      -
        type: text
        text: Light
        marks:
          -
            type: bold
      -
        type: text
        text: ', '
      -
        type: text
        text: Dark
        marks:
          -
            type: bold
      -
        type: text
        text: ', or '
      -
        type: text
        text: System
        marks:
          -
            type: bold
      -
        type: text
        text: ". This only applies to the browser you're using. A kiosk has "
      -
        type: text
        text: 'its own appearance setting'
        marks:
          -
            type: link
            attrs:
              href: /docs/kiosk/display-settings
      -
        type: text
        text: .
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Delete your account'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Want a copy of your things first? '
      -
        type: text
        text: 'Download your household'
        marks:
          -
            type: link
            attrs:
              href: '/docs/teams#download-your-household'
      -
        type: text
        text: ' before you delete anything.'
  -
    type: orderedList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Open '
              -
                type: text
                text: 'Settings → Profile'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and scroll to '
              -
                type: text
                text: 'Delete account'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ". In the mobile app, it's "
              -
                type: text
                text: 'Settings → Delete account'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Select '
              -
                type: text
                text: 'Delete account'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', enter your password, and confirm.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'When your account is deleted:'
  -
    type: bulletList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Your account, your personal team, and any team where you're the only member are deleted, with all their recipes, inventory, lists, routines, and photos."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'In teams you share with others, your own lists and routines are deleted. The rest stays with the team.'
  -
    type: set
    attrs:
      id: LYyOaCHL
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "If you own a shared team that still has other members, you can't delete your account yet. Open "
              -
                type: text
                text: 'Manage teams'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and either make someone else the owner with '
              -
                type: text
                text: 'Make owner'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or remove the other members.'
  -
    type: set
    attrs:
      id: cIxtZIcm
      values:
        type: callout
        kind: danger
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Deleting your account is permanent and can't be undone."
---
