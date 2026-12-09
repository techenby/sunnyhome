---
id: df2c2438-b3c8-4e7a-8b45-9b0fa24e9568
blueprint: doc
title: 'Set up a kiosk'
description: 'Pair a tablet or spare screen with your household, and see how it stays up to date.'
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
        text: "A kiosk is a shared screen for your household's calendar, routines, and lists. A tablet on the wall or a screen on the kitchen counter works well."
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
                text: "On the screen you want to use, open SunnyHome's "
              -
                type: text
                text: /kiosk
                marks:
                  -
                    type: code
              -
                type: text
                text: ' page. It shows a QR code and a pairing code.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Scan the QR code with a phone where you're signed in to SunnyHome. The code lasts 15 minutes, and the screen shows a new one when it runs out."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Give the display a name if you like, such as "Kitchen display". If you''re on more than one team, pick the team under '
              -
                type: text
                text: 'Pair to team'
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
                text: 'Pair display'
                marks:
                  -
                    type: bold
              -
                type: text
                text: '. The kiosk opens on the calendar.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Use the kiosk sidebar to switch between '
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
        text: 'Anything done on the kiosk, like checking off a step, is recorded as the person who paired it. If that person leaves the team, the kiosk unpairs itself.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Keeping it up to date'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The kiosk reloads its data every ten minutes. To see a change straight away, select '
      -
        type: text
        text: Refresh
        marks:
          -
            type: bold
      -
        type: text
        text: ' at the bottom of the kiosk sidebar.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If the network drops or the kiosk keeps hitting errors, it reloads itself once it can reach SunnyHome again.'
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
        text: 'Team owners and admins can unpair a display. In the web app, open '
      -
        type: text
        text: Kiosk
        marks:
          -
            type: bold
      -
        type: text
        text: ', then '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ', and select '
      -
        type: text
        text: Forget
        marks:
          -
            type: bold
      -
        type: text
        text: ' next to the display under '
      -
        type: text
        text: 'Paired displays'
        marks:
          -
            type: bold
      -
        type: text
        text: '. The display goes back to the pairing screen.'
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
                text: 'Change how the kiosk looks'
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
                text: 'Check off routines'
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
                text: 'Use shared lists'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/checklists
---
