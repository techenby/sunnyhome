---
id: 76868834-f850-4c35-b98f-c6e76f32463f
blueprint: doc
title: 'Mobile app'
description: 'Use SunnyHome on iOS and Android with offline support, Cook mode timers, bulk photo scanning, and QR label printing.'
icon: device-phone-mobile
color: gray
group: more
platforms:
  - mobile
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: "The SunnyHome mobile app brings your household's routines, lists, recipes, calendars, and inventory to iOS and Android phones. It stores a local copy of your household data so you can keep using SunnyHome even when you are offline, such as in a grocery store, basement, or garage."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The mobile app is designed for phones in portrait orientation and connects to '
      -
        type: text
        text: sunnyhome.app
        marks:
          -
            type: code
      -
        type: text
        text: '. If you self-host SunnyHome, see '
      -
        type: text
        text: 'Host Your Own SunnyHome'
        marks:
          -
            type: link
            attrs:
              href: '/docs/self-hosting#connect-ai-assistants-and-the-mobile-app'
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
        text: 'Get around the app'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'After signing in (and completing the first-time home setup if your account is new), five tabs appear along the bottom:'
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
                text: Summary
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' shows pending team invitations, '
              -
                type: text
                text: 'Coming up'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' events for today and tomorrow, recent recipes, and recent inventory items. Pull down to sync right away, tap the gear icon for '
              -
                type: text
                text: Settings
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or use the '
              -
                type: text
                text: +
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' menu for quick actions ('
              -
                type: text
                text: 'New recipe'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Add to inventory'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Bulk add'
                marks:
                  -
                    type: bold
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
                text: Today
                marks:
                  -
                    type: bold
              -
                type: text
                text: " shows the day's calendar events and active routines. Use "
              -
                type: text
                text: 'Previous day'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Today
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and '
              -
                type: text
                text: 'Next day'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to browse up to 7 days back and 8 days forward, or select '
              -
                type: text
                text: 'All routines'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to create and edit routines and their steps.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Inventory
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' browses '
              -
                type: text
                text: 'Places in your home'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and '
              -
                type: text
                text: 'Not in a place yet'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', searches item names and extra detail values, scans QR labels, and opens '
              -
                type: text
                text: 'Recently deleted'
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
                text: Recipes
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' searches your cookbook, imports recipes from URLs, starts '
              -
                type: text
                text: Cook
                marks:
                  -
                    type: bold
              -
                type: text
                text: 'mode, remixes recipes, and shares public links.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Lists
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' manages '
              -
                type: text
                text: To-do
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Shopping
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and '
              -
                type: text
                text: 'Wish list'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' items with fast inline entry and optional links on wish lists.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Offline mode and syncing'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'SunnyHome keeps a local database and thumbnail cache on your phone. Changes you make offline are queued automatically and synced as soon as you have a connection.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'What works offline'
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
                text: 'Viewing synced teams, recipes, inventory items and photos, lists, routines, '
              -
                type: text
                text: Today
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and '
              -
                type: text
                text: Tomorrow
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' routine schedules, and the last synced calendar events.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Creating, editing, deleting, moving, and reordering inventory items and photos, restoring or permanently deleting items in '
              -
                type: text
                text: 'Recently deleted'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and using '
              -
                type: text
                text: 'Bulk add'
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
                text: 'Creating, editing, remixing, and deleting recipes, and using '
              -
                type: text
                text: Cook
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' mode.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Creating, editing, checking off, unchecking all, and deleting list items and lists.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Creating, editing, and reordering routines and steps, and checking off steps for today or past days.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Generating inventory QR code labels.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'What requires a connection'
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
                text: 'Signing in, registering, verifying your email, or resetting your password.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Changing your profile, password, or deleting your account.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Team management (creating or renaming a team, changing timezone or week start, inviting members, accepting or declining invitations, changing roles, or leaving a team).'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Importing a recipe from a URL, turning a public recipe link on or off, saving a shared recipe, or copying a recipe to another team.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Inventory '
              -
                type: text
                text: 'Make copies'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and '
              -
                type: text
                text: 'Move to another team'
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
                text: 'Adding, editing, or removing calendar feeds, refreshing calendar events, and viewing routine days beyond today and tomorrow.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'When syncing happens'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The app syncs automatically when you open a screen with stale data, every 60 seconds while active, right after you save a change, and periodically in the background. Pull down on '
      -
        type: text
        text: Summary
        marks:
          -
            type: bold
      -
        type: text
        text: ' (or '
      -
        type: text
        text: Calendar
        marks:
          -
            type: bold
      -
        type: text
        text: ') whenever you want to force a sync.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If the server rejects a change that was saved while you were offline—for example, because an item was deleted on another device—a '
      -
        type: text
        text: 'Not saved'
        marks:
          -
            type: bold
      -
        type: text
        text: ' card appears on that record explaining why. You can edit the record to try again or select '
      -
        type: text
        text: 'Discard change'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to revert it.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Bulk add to inventory'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Bulk add'
        marks:
          -
            type: bold
      -
        type: text
        text: ' lets you photograph several belongings in a row and file them into the same place or storage container at once:'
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
                text: Inventory
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and select '
              -
                type: text
                text: '+ → Bulk add'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (or '
              -
                type: text
                text: '+ → Bulk add'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' from '
              -
                type: text
                text: Summary
                marks:
                  -
                    type: bold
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
                text: 'Choose where the items belong under '
              -
                type: text
                text: 'Adding to'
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
                text: 'Take photos'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' or '
              -
                type: text
                text: 'Choose photos'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (up to 5 photos at a time from your library).'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Review each item's name and quantity, edit anything that needs adjustment, and confirm to add them all."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Your work stays saved as a draft per team until you submit it or choose '
      -
        type: text
        text: 'Start over'
        marks:
          -
            type: bold
      -
        type: text
        text: .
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
                text: 'Continuous camera (iOS):'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Taking photos keeps the camera open between shots and includes a '
              -
                type: text
                text: '+1'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' button to add another copy of the item you just photographed without taking a second photo.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Optional name suggestions (iOS 27 with Apple Intelligence):'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Off unless you turn on '
              -
                type: text
                text: 'Suggest names from photos'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in '
              -
                type: text
                text: 'Settings → Privacy'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ". The setting only appears on iPhones that support it. When it's on, SunnyHome runs on-device to suggest a name, category, and quantity for each photo. Photos never leave your device for identification. You can also add an optional hint under "
              -
                type: text
                text: 'What are you scanning?'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " to improve suggestions. When it's off, you name each item yourself."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Scan and print inventory labels'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Every synced inventory entry has its own scannable QR label:'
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
                text: 'Print a label:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Open an inventory entry, open the '
              -
                type: text
                text: 'More (…)'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' menu, and select '
              -
                type: text
                text: 'Print label'
                marks:
                  -
                    type: bold
              -
                type: text
                text: '. From there you can '
              -
                type: text
                text: 'Copy name'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Copy link'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or '
              -
                type: text
                text: 'Share for printing'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to send the QR image to a label printer app (such as Niimbot) or AirPrint. New items created offline show '
              -
                type: text
                text: 'Print label'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' once they have synced.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Scan a label:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Tap '
              -
                type: text
                text: 'Scan label'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in the '
              -
                type: text
                text: Inventory
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' search bar and point your camera at a SunnyHome QR label. SunnyHome switches to the right team automatically and opens the entry. If the item was moved to '
              -
                type: text
                text: 'Recently deleted'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', SunnyHome tells you and offers a shortcut to open it there.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Cook mode on mobile'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open any recipe with ingredients or instructions and select '
      -
        type: text
        text: Cook
        marks:
          -
            type: bold
      -
        type: text
        text: ' to launch a hands-free cooking view:'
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
                text: 'Your screen stays awake automatically ('
              -
                type: text
                text: 'Screen stays on'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ') until you leave Cook mode, and your progress is saved locally for 12 hours.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Prep
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' lets you adjust '
              -
                type: text
                text: Servings
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to scale ingredient amounts and check off ingredients as you gather them.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Cook
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' steps through instructions one at a time and automatically detects durations (up to 4 hours) to offer one-tap '
              -
                type: text
                text: 'Start timer'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' buttons.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Running timers schedule a local notification when time is up—tapping the notification returns you to Cook mode. On '
              -
                type: text
                text: iOS
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', running timers also appear as a '
              -
                type: text
                text: 'Live Activity'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' countdown on your Lock Screen and Dynamic Island.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Calendar on mobile'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Tap '
      -
        type: text
        text: 'Coming up'
        marks:
          -
            type: bold
      -
        type: text
        text: ' on '
      -
        type: text
        text: Summary
        marks:
          -
            type: bold
      -
        type: text
        text: ' to open the '
      -
        type: text
        text: Calendar
        marks:
          -
            type: bold
      -
        type: text
        text: " agenda, which shows the next six weeks (42 days) of events from your team's connected iCal feeds."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open '
      -
        type: text
        text: 'More (…) → Calendars'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to add, edit, or remove calendar feeds directly from your phone. Like on the kiosk, calendar events in SunnyHome are read-only.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Settings, appearance, and privacy'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Tap the gear icon on '
      -
        type: text
        text: Summary
        marks:
          -
            type: bold
      -
        type: text
        text: ' to open '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ':'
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
                text: 'Switch teams, accept or decline pending invitations, create a '
              -
                type: text
                text: 'New team'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ", or open your current team's settings (rename, timezone, week start, members, and invitations)."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Update your '
              -
                type: text
                text: Account
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' name or email, change your '
              -
                type: text
                text: Password
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Log out'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or '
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
                text: 'Under '
              -
                type: text
                text: Privacy
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', choose whether to '
              -
                type: text
                text: 'Suggest names from photos'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in Bulk add (on supported iPhones) and whether to '
              -
                type: text
                text: 'Share crash reports'
                marks:
                  -
                    type: bold
              -
                type: text
                text: '. Both are off by default.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "The app automatically follows your phone's system light or dark appearance."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'What still requires the website'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A few account and household tasks open the SunnyHome website in an in-app browser or must be done on the web:'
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
                text: 'Setting up or managing '
              -
                type: text
                text: 'Two-factor authentication'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Passkeys
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and '
              -
                type: text
                text: 'API tokens / AI assistants'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (linked via '
              -
                type: text
                text: 'Settings → Security settings'
                marks:
                  -
                    type: bold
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
                text: 'Transferring team ownership ('
              -
                type: text
                text: 'Make owner'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ') or '
              -
                type: text
                text: 'deleting a team'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (linked via '
              -
                type: text
                text: 'Team Settings → Open team page'
                marks:
                  -
                    type: bold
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
                text: 'Pairing and configuring a '
              -
                type: text
                text: 'kiosk display'
                marks:
                  -
                    type: link
                    attrs:
                      href: /docs/kiosk/set-up
              -
                type: text
                text: .
---
