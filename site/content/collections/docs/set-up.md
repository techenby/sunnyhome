---
id: ce0c5dff-bbf4-416f-aae3-4aa6c592cc30
blueprint: doc
title: 'Set up a kiosk'
description: 'Pair a shared display with SunnyHome and understand how it refreshes, recovers, and records changes.'
icon: qr-code
color: violet
platforms:
  - web
  - kiosk
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A kiosk is a shared SunnyHome display for calendars, routines, lists, and weather—ideal for a wall-mounted tablet or countertop screen.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Pair a display'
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
                text: "Open SunnyHome's "
              -
                type: text
                text: /kiosk
                marks:
                  -
                    type: code
              -
                type: text
                text: ' page on the device that will be used as the display.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Scan the QR code with a phone or computer where you are signed in to SunnyHome. You can also open the displayed pairing URL manually. Each pairing code lasts 15 minutes and rotates automatically if it expires before you scan it.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Give the display an optional name, choose the team it should show, and select '
              -
                type: text
                text: 'Pair display'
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
                text: 'After the display loads, use the kiosk sidebar to switch between '
              -
                type: text
                text: Calendar
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Routines
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and '
              -
                type: text
                text: Lists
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
        text: 'Actions performed on the kiosk are credited to the SunnyHome account that paired the display. If that account later loses access to the team, the kiosk is unpaired automatically.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Refresh and automatic recovery'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Kiosk pages refresh their data automatically every ten minutes. Select '
      -
        type: text
        text: Refresh
        marks:
          -
            type: bold
      -
        type: text
        text: ' at the bottom of the kiosk sidebar when you want to load a change immediately.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If the display loses its network connection or encounters repeated errors, the kiosk automatically attempts to reload and recover once connectivity returns.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Remove a display'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Team owners and admins can disconnect a paired display at any time from '
      -
        type: text
        text: 'Kiosk → Settings → Paired displays'
        marks:
          -
            type: bold
      -
        type: text
        text: ' in the main app by selecting '
      -
        type: text
        text: Forget
        marks:
          -
            type: bold
      -
        type: text
        text: '. The display returns to the QR pairing screen.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Next steps'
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
                text: 'Customize display settings, weather, screensaver, and night mode'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/kiosk/display-settings
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Add calendar feeds'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/kiosk/calendar-feeds
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Complete scheduled routines'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/routines
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Use shared lists and checklists'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/checklists
---
