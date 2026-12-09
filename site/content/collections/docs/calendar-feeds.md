---
id: fac36310-0ece-43c3-90a1-92dca77bb654
blueprint: doc
title: 'Calendar feeds'
description: 'Add Proton Calendar, Google Calendar, or other iCal feeds to your kiosk, Dashboard, and mobile app.'
icon: calendar-days
color: violet
platforms:
  - web
  - mobile
  - kiosk
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Calendar feeds display events from an external calendar across SunnyHome—on your kiosk '
      -
        type: text
        text: Calendar
        marks:
          -
            type: bold
      -
        type: text
        text: ', the kiosk screensaver ('
      -
        type: text
        text: 'Next up'
        marks:
          -
            type: bold
      -
        type: text
        text: '), the main app '
      -
        type: text
        text: Dashboard
        marks:
          -
            type: bold
      -
        type: text
        text: ' ('
      -
        type: text
        text: 'Coming up'
        marks:
          -
            type: bold
      -
        type: text
        text: '), and the '
      -
        type: text
        text: 'mobile app'
        marks:
          -
            type: bold
      -
        type: text
        text: '. Each feed needs an iCalendar ('
      -
        type: text
        text: .ics
        marks:
          -
            type: code
      -
        type: text
        text: ') URL from your calendar provider.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Calendar feeds are read-only. Changes made in SunnyHome do not update the original calendar. SunnyHome refreshes feeds every 15 minutes, so new or edited events may take a short time to appear. Each team can connect up to 25 calendar feeds.'
  -
    type: set
    attrs:
      id: XLktpgip
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Treat a calendar feed URL like a password. Anyone with the URL may be able to view your calendar. Do not paste it into email, chat, or other public places.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Add a feed'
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
                text: Kiosk
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' from the sidebar.'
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
                text: Calendar
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in the Kiosk configuration sidebar.'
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
                text: 'Add feed'
                marks:
                  -
                    type: bold
              -
                type: text
                text: .
  -
    type: set
    attrs:
      id: lxZYlAtY
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'You can also add, edit, or remove calendar feeds from the '
              -
                type: text
                text: 'mobile app'
                marks:
                  -
                    type: link
                    attrs:
                      href: '/docs/mobile-app#calendar-on-mobile'
              -
                type: text
                text: ' under '
              -
                type: text
                text: 'Calendar → More (…) → Calendars'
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
        type: image
        attrs:
          src: 'asset::assets::docs/kiosk/calendar-feeds/kiosk-calendar-feeds.png'
          alt: 'The kiosk Calendar feeds page with the Add feed button.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Enter the following details:'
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
                text: Name
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': A recognizable name, such as '
              -
                type: text
                text: Personal
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: Family
                marks:
                  -
                    type: code
              -
                type: text
                text: ', or '
              -
                type: text
                text: Work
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
                text: URL
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': The iCalendar URL copied from Proton Calendar, Google Calendar, or another calendar provider. You can paste a '
              -
                type: text
                text: 'webcal://'
                marks:
                  -
                    type: code
              -
                type: text
                text: ' or '
              -
                type: text
                text: 'webcals://'
                marks:
                  -
                    type: code
              -
                type: text
                text: ' link as it is; SunnyHome saves it as '
              -
                type: text
                text: 'https://'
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
                text: Color
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": The color used for this feed's events on the kiosk."
  -
    type: paragraph
    content:
      -
        type: image
        attrs:
          src: 'asset::assets::docs/kiosk/calendar-feeds/kiosk-add-feed.png'
          alt: 'The Add Feed form with fields for a name, URL, and color.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Select '
      -
        type: text
        text: Create
        marks:
          -
            type: bold
      -
        type: text
        text: ' to add the feed. Repeat these steps for each calendar you want to display.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Get your calendar URL'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Choose your calendar provider below for step-by-step instructions.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Proton Calendar'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Sharing a Proton calendar by link needs a paid Proton plan and the Proton Calendar web app. Proton's guide, "
      -
        type: text
        text: 'How to share a calendar with anyone via a link'
        marks:
          -
            type: link
            attrs:
              href: 'https://proton.me/support/share-calendar-via-link'
      -
        type: text
        text: ', shows each step.'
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
                text: 'Proton Calendar'
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://calendar.proton.me/'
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
                text: 'My calendars'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', open the menu next to the calendar you want to add.'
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
                text: Share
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
                text: 'Share with anyone'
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
                text: 'Choose the access level for the feed. '
              -
                type: text
                text: 'Full view'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' includes event details; use a more limited option if the kiosk should only show availability.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Optionally enter a label so you can identify the link later.'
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
                text: Create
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
                text: 'Copy link'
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
        text: "Return to SunnyHome's "
      -
        type: text
        text: 'Add Feed'
        marks:
          -
            type: bold
      -
        type: text
        text: ' form, paste the link into '
      -
        type: text
        text: URL
        marks:
          -
            type: bold
      -
        type: text
        text: ', choose a name and color, and select '
      -
        type: text
        text: Create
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
        type: image
        attrs:
          src: 'asset::assets::docs/kiosk/calendar-feeds/kiosk-add-proton-feed.png'
          alt: 'A Proton Calendar URL entered in the kiosk Add Feed form.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Google Calendar'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Google Calendar must be opened in a desktop browser to copy an iCal address. Google's guide, "
      -
        type: text
        text: 'Sync your calendar with another computer application'
        marks:
          -
            type: link
            attrs:
              href: 'https://support.google.com/calendar/answer/37648'
      -
        type: text
        text: ', shows each step.'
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
                text: 'Google Calendar'
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://calendar.google.com/'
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
                text: 'My calendars'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', open the menu next to the calendar you want to add.'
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
                text: 'Settings and sharing'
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
                text: 'Scroll to '
              -
                type: text
                text: 'Integrate calendar'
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
                text: 'Secret address in iCal format'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', select the copy button.'
  -
    type: set
    attrs:
      id: 2IyeU1cE
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Use the '
              -
                type: text
                text: 'Secret address in iCal format'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' unless you intentionally made the calendar public. The public iCal address does not work for a private calendar.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Return to SunnyHome's "
      -
        type: text
        text: 'Add Feed'
        marks:
          -
            type: bold
      -
        type: text
        text: ' form, paste the address into '
      -
        type: text
        text: URL
        marks:
          -
            type: bold
      -
        type: text
        text: ', choose a name and color, and select '
      -
        type: text
        text: Create
        marks:
          -
            type: bold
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
        text: 'Troubleshoot failing feeds'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If SunnyHome cannot fetch a feed, it displays a '
      -
        type: text
        text: Failing
        marks:
          -
            type: bold
      -
        type: text
        text: ' badge and error message on the '
      -
        type: text
        text: 'Kiosk → Calendar'
        marks:
          -
            type: bold
      -
        type: text
        text: ' configuration page (as well as a warning indicator in the kiosk calendar header and mobile Calendar view). Common causes include:'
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
                text: "Using Google Calendar's public iCal URL instead of the "
              -
                type: text
                text: 'Secret address in iCal format'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' for a private calendar.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A revoked or expired sharing link in your calendar provider.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Edit the feed to paste a fresh URL, or remove the feed if you no longer use it.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Remove access'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Removing a feed stops SunnyHome from displaying it, but does not invalidate the feed URL. If a URL was exposed or should no longer work, revoke or reset it in Proton Calendar or Google Calendar as well.'
---
