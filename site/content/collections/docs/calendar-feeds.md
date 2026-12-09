---
id: e295a446-5ff8-41d4-9239-86496b8063b7
blueprint: doc
title: 'Calendar feeds'
description: 'Show events from Proton Calendar, Google Calendar, or any other iCal calendar on the kiosk, the Dashboard, and the mobile app.'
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
        text: 'A calendar feed brings events from a calendar you already use into SunnyHome. They show on the kiosk calendar and screensaver, in '
      -
        type: text
        text: 'Coming up'
        marks:
          -
            type: bold
      -
        type: text
        text: " on the Dashboard, and in the mobile app. All you need is the calendar's iCal ("
      -
        type: text
        text: .ics
        marks:
          -
            type: code
      -
        type: text
        text: ') link.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Feeds only go one way: SunnyHome shows the events but can't change them. It checks each feed every 15 minutes, so a new event can take a little while to appear. A team can have up to 25 feeds."
  -
    type: set
    attrs:
      id: 1sGYeB7f
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Keep a feed's link private, like a password. Anyone who has it can see that calendar."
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
                text: 'In the web app, open '
              -
                type: text
                text: Kiosk
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' from the sidebar, then '
              -
                type: text
                text: Calendar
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
                text: 'Add feed'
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
                text: 'Fill in the form:'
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
                        text: ': something you''ll recognize, like "Family" or "Work".'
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
                        text: ': the iCal link from your calendar. A '
                      -
                        type: text
                        text: 'webcal://'
                        marks:
                          -
                            type: code
                      -
                        type: text
                        text: ' link works too.'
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
                        text: ": the color for this calendar's events."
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
    type: paragraph
    content:
      -
        type: text
        text: 'Repeat for each calendar you want to show.'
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
        type: image
        attrs:
          src: 'asset::assets::docs/kiosk/calendar-feeds/kiosk-add-feed.png'
          alt: 'The Add Feed form with fields for a name, URL, and color.'
  -
    type: set
    attrs:
      id: YvYaQd3j
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'In the '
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
                text: ', you can manage feeds too: open '
              -
                type: text
                text: Calendar
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', then the '
              -
                type: text
                text: More
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' menu, then '
              -
                type: text
                text: Calendars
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
        text: 'Get your calendar URL'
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
        text: "Sharing a Proton calendar by link needs a paid Proton plan and the Proton Calendar website. Proton's own guide, "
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
        text: ', has pictures of each step.'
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
                text: ', open the menu next to the calendar.'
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
                text: ', then '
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
                text: 'Choose what the link shows. '
              -
                type: text
                text: 'Full view'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " includes event details. Pick a more limited option if the kiosk should only show when you're busy."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Add a label if you like, so you can find the link later.'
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
                text: ', then '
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
        text: 'Back in SunnyHome, paste the link into '
      -
        type: text
        text: URL
        marks:
          -
            type: bold
      -
        type: text
        text: ' on the '
      -
        type: text
        text: 'Add Feed'
        marks:
          -
            type: bold
      -
        type: text
        text: ' form.'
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
        text: "You'll need Google Calendar on a computer for this, not the phone app. Google's own guide, "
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
        text: ', has more detail.'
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
                text: ', open the menu next to the calendar.'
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
                text: 'Scroll down to '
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
      id: 0M6LqGUa
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Use the secret address. The public address only works if you've made the calendar public."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Back in SunnyHome, paste the address into '
      -
        type: text
        text: URL
        marks:
          -
            type: bold
      -
        type: text
        text: ' on the '
      -
        type: text
        text: 'Add Feed'
        marks:
          -
            type: bold
      -
        type: text
        text: ' form.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'If a feed stops working'
  -
    type: paragraph
    content:
      -
        type: text
        text: "When SunnyHome can't load a feed, it shows a "
      -
        type: text
        text: Failing
        marks:
          -
            type: bold
      -
        type: text
        text: ' badge on the feed in '
      -
        type: text
        text: 'Kiosk → Calendar'
        marks:
          -
            type: bold
      -
        type: text
        text: '. A warning also shows on the kiosk calendar and in the mobile app. The usual causes are:'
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
                text: 'A Google calendar added with its public address instead of the secret one.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A sharing link that was turned off or reset in Proton or Google.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Edit the feed and paste a fresh link, or remove the feed if you don't need it."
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
        text: 'Removing a feed hides it from SunnyHome, but the link itself still works. If someone else might have the link, turn it off or reset it in Proton Calendar or Google Calendar too.'
---
