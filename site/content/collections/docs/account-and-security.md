---
id: 1446eb40-5bfb-49d2-ac3d-e12e00462f65
blueprint: doc
title: 'Account and security'
description: 'Update your profile, change your password, set up two-factor authentication or passkeys, choose a theme, and delete your account.'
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
        text: 'Manage your personal account details, sign-in security, and theme preferences from '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ' in your account menu at the bottom of the sidebar.'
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
        text: ' to update your '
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
        text: ' address, then select '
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
        text: 'If you change your email address, SunnyHome marks the new address unverified and sends a new verification link. Open that link to confirm the change.'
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
      id: xCfU1jMD
      values:
        type: callout
        kind: important
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Changing your password automatically signs out every other browser session, HTTP API token, and connected AI assistant so only your current session stays active.'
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
        text: 'Two-factor authentication adds a six-digit code from an authenticator app (such as 1Password, Authy, Google Authenticator, or Apple Passwords) whenever you sign in with your password.'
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
                text: 'Scan the QR code with your authenticator app, or enter the setup key manually.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Enter the six-digit code from your authenticator app to confirm setup.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Once enabled, view and save your '
      -
        type: text
        text: 'recovery codes'
        marks:
          -
            type: bold
      -
        type: text
        text: ' in a safe place. Each recovery code can be used once to sign in if you lose access to your authenticator app. You can regenerate recovery codes or select '
      -
        type: text
        text: 'Disable 2FA'
        marks:
          -
            type: bold
      -
        type: text
        text: 'from the same section later.'
  -
    type: set
    attrs:
      id: s2f9eO88
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'On the SunnyHome mobile app, two-factor authentication works at sign-in with either an authenticator code or a recovery code, but enabling, disabling, or regenerating recovery codes must be done on the website.'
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
        text: 'Passkeys let you sign in on the web without typing a password, using Face ID, Touch ID, Windows Hello, or a hardware security key.'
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
                text: 'Give the passkey a recognizable '
              -
                type: text
                text: 'Passkey name'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (for example, '
              -
                type: text
                text: 'MacBook Pro'
                marks:
                  -
                    type: code
              -
                type: text
                text: 'or '
              -
                type: text
                text: iPhone
                marks:
                  -
                    type: code
              -
                type: text
                text: ).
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
                text: ' and follow your browser or device prompt.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Each saved passkey shows when it was added and when it was last used. Use the trash button next to a passkey and confirm '
      -
        type: text
        text: 'Remove passkey'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to revoke it.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If your browser does not support WebAuthn passkeys, SunnyHome lets you know on the Security page.'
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
        text: ' to switch between '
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
        text: ', and '
      -
        type: text
        text: System
        marks:
          -
            type: bold
      -
        type: text
        text: ' themes. This preference is saved in your current browser and is separate from a '
      -
        type: text
        text: "kiosk display's appearance"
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
        text: 'You can permanently delete your account from '
      -
        type: text
        text: 'Settings → Profile'
        marks:
          -
            type: bold
      -
        type: text
        text: ' (or from '
      -
        type: text
        text: 'Settings → Delete account'
        marks:
          -
            type: bold
      -
        type: text
        text: ' in the mobile app):'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Want to keep a copy first? '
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
        text: 'before you delete anything.'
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
                text: 'Scroll to '
              -
                type: text
                text: 'Delete account'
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
                text: ', enter your current password, and confirm.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'What happens when your account is deleted:'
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
                text: 'Your account, your personal team, and any other teams where you are the only member are permanently deleted along with all of their recipes, inventory, lists, routines, and photos.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'In shared teams that have other members, your personal lists and routines are deleted, while shared household items stay with the team.'
  -
    type: set
    attrs:
      id: kEs0gsb8
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'If you are the '
              -
                type: text
                text: Owner
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' of a shared team that still has other members, SunnyHome blocks account deletion until you open '
              -
                type: text
                text: 'Manage teams'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and either transfer ownership to another member ('
              -
                type: text
                text: 'Make owner'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ') or remove the remaining members.'
  -
    type: set
    attrs:
      id: u3Pfh6dc
      values:
        type: callout
        kind: danger
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Account deletion is permanent and cannot be undone.'
---
