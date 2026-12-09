---
id: b1cb2a77-9338-44ff-b4de-e57f2289126f
blueprint: doc
title: Inventory
description: 'Organize household belongings by place, storage, and thing, with photos, extra details, and QR codes.'
icon: archive-box
color: blue
group: house
platforms:
  - web
  - mobile
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Inventory helps a team record where household belongings are stored. Entries can be nested inside one another, creating paths such as '
      -
        type: text
        text: 'Garage → Blue Bin → Extension Cord'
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
        text: 'At the top level, SunnyHome groups entries into '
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
        text: .
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Choose an entry type'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Every entry has one of three types:'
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
                text: Place
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' for a room or area, such as a garage, closet, pantry, or shed.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Storage
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' for something that holds things, such as a shelf, box, tote, or drawer.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Thing
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' for an object you want to find later.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The type supplies a recognizable icon and can be used as a filter. '
      -
        type: text
        text: 'Where does it go?'
        marks:
          -
            type: bold
      -
        type: text
        text: ' determines where the entry sits in the hierarchy.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Add an inventory entry'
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
                text: ' from the main sidebar.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Navigate into the place or storage container where the entry belongs, if needed.'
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
                text: Add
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
                text: 'Enter a name and choose '
              -
                type: text
                text: Place
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Storage
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or '
              -
                type: text
                text: Thing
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
                text: 'Confirm '
              -
                type: text
                text: 'Where does it go?'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', or choose '
              -
                type: text
                text: Home
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' / '
              -
                type: text
                text: 'Not in a place yet'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to put it at the top level.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Optionally add a JPG or PNG photo up to 10 MB. You can add more photos from the entry's page once it is saved."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Add any '
              -
                type: text
                text: 'Extra details'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' you want (up to 50 key/value pairs), such as serial number, purchase date, size, or warranty information.'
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
    type: paragraph
    content:
      -
        type: text
        text: 'Select an entry with contents inside it to browse its contents, or select a leaf entry to open its page. Use the breadcrumbs to move back up the hierarchy.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'When you open an empty '
      -
        type: text
        text: Place
        marks:
          -
            type: bold
      -
        type: text
        text: ', SunnyHome offers one-click '
      -
        type: text
        text: Storage
        marks:
          -
            type: bold
      -
        type: text
        text: 'suggestions tailored to that room so you can set up common shelves and bins quickly.'
  -
    type: set
    attrs:
      id: l41x277z
      values:
        type: callout
        kind: tip
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Adding a whole shelf or box at once? Use '
              -
                type: text
                text: 'Bulk add'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in the '
              -
                type: text
                text: 'mobile app'
                marks:
                  -
                    type: link
                    attrs:
                      href: '/docs/mobile-app#bulk-add-to-inventory'
              -
                type: text
                text: ' to photograph several belongings in a row. On supported iPhones it can also suggest names from the photos, which is off until you turn it on in '
              -
                type: text
                text: 'Settings → Privacy'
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
        text: 'View an entry'
  -
    type: paragraph
    content:
      -
        type: text
        text: "An entry's page shows its type, "
      -
        type: text
        text: 'Where it is'
        marks:
          -
            type: bold
      -
        type: text
        text: ' (with clickable parent links and a '
      -
        type: text
        text: Move
        marks:
          -
            type: bold
      -
        type: text
        text: ' button), its photos, its '
      -
        type: text
        text: Details
        marks:
          -
            type: bold
      -
        type: text
        text: ', and '
      -
        type: text
        text: "What's inside"
        marks:
          -
            type: bold
      -
        type: text
        text: '. Select '
      -
        type: text
        text: 'Add something here'
        marks:
          -
            type: bold
      -
        type: text
        text: ' (or '
      -
        type: text
        text: 'Put something inside'
        marks:
          -
            type: bold
      -
        type: text
        text: ') to create a new entry already placed inside it. Use '
      -
        type: text
        text: View
        marks:
          -
            type: bold
      -
        type: text
        text: " in an entry's menu to open its page from the inventory list."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Photos and QR labels'
  -
    type: paragraph
    content:
      -
        type: text
        text: "An entry can hold up to 10 photos (up to 10 MB each). The first photo is the primary one shown as the thumbnail in lists and next to the entry's name."
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: Web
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
                text: 'Manage photos:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " On an entry's page, select a thumbnail to view it larger or step through with the arrows. Select "
              -
                type: text
                text: 'Add photo'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to upload more, '
              -
                type: text
                text: 'Make primary'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to move a photo to the front, drag thumbnails to reorder, or use the trash button to delete a photo.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'QR codes:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Select '
              -
                type: text
                text: 'QR code'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " from an entry's page or menu to show a scannable QR code and short link ("
              -
                type: text
                text: /i/<id>
                marks:
                  -
                    type: code
              -
                type: text
                text: "). Scanning it opens the entry's contents if it holds other entries, or its detail page otherwise."
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Mobile App'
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
                text: 'Manage photos:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " Open an entry's "
              -
                type: text
                text: Edit
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' screen to take or choose photos, '
              -
                type: text
                text: 'Make main photo'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', move photos up or down, or delete them (works offline).'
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
                text: " Open an entry's "
              -
                type: text
                text: 'More (…)'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' menu and select '
              -
                type: text
                text: 'Print label'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to copy the name/link or '
              -
                type: text
                text: 'Share for printing'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to a label printer app or AirPrint.'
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
                text: ' search bar to scan a SunnyHome QR label and jump straight to the entry (automatically switching teams if needed).'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Search, filter, and update inventory'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Use the search field to find entries anywhere in the inventory by '
      -
        type: text
        text: name
        marks:
          -
            type: bold
      -
        type: text
        text: ' or by '
      -
        type: text
        text: 'extra detail values'
        marks:
          -
            type: bold
      -
        type: text
        text: '. Each result shows any matched detail and the full path under '
      -
        type: text
        text: 'Where it is'
        marks:
          -
            type: bold
      -
        type: text
        text: '. The filter menu can limit results to '
      -
        type: text
        text: Place
        marks:
          -
            type: bold
      -
        type: text
        text: ', '
      -
        type: text
        text: Storage
        marks:
          -
            type: bold
      -
        type: text
        text: ', or '
      -
        type: text
        text: Thing
        marks:
          -
            type: bold
      -
        type: text
        text: ', and can turn on '
      -
        type: text
        text: 'Show deleted'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to inspect deleted entries.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "An entry's menu provides these actions:"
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
                text: Edit
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' changes its name, type, location, or extra details.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'QR code'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' creates a scannable link back to the entry.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Make copies'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' creates up to 25 copies, useful for similar containers or repeated household items.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Move to another team'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' transfers the entry (and everything inside it) to another team you belong to.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Delete
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' moves the entry into the deleted-items view. Any entries that were inside it move to '
              -
                type: text
                text: 'Not in a place yet'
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
        text: 'Select multiple entries using their checkboxes to '
      -
        type: text
        text: Move
        marks:
          -
            type: bold
      -
        type: text
        text: ' or '
      -
        type: text
        text: Delete
        marks:
          -
            type: bold
      -
        type: text
        text: ' them together. In the '
      -
        type: text
        text: 'Show deleted'
        marks:
          -
            type: bold
      -
        type: text
        text: ' view, use '
      -
        type: text
        text: Restore
        marks:
          -
            type: bold
      -
        type: text
        text: ' (individually or in bulk) to return entries, or '
      -
        type: text
        text: 'Delete forever'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to remove an entry permanently.'
  -
    type: set
    attrs:
      id: 3RmMbDcB
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Delete forever'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' cannot be undone.'
---
