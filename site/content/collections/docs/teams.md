---
id: 1626b8ad-e3be-41a9-9ae0-a552ae56af81
blueprint: doc
title: 'Teams and households'
description: "Keep each household's things separate, invite people, choose what they can do, download a copy, and leave or delete a team."
icon: users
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
        text: "A team is a household's shared space in SunnyHome. Recipes, inventory, routines, lists, calendar feeds, and kiosk settings all belong to a team, so different households keep their things apart."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Every account starts with a '
      -
        type: text
        text: Personal
        marks:
          -
            type: bold
      -
        type: text
        text: ' team. You can also make or join other teams, and own up to 10.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Switch teams'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Use the team switcher at the top of the sidebar and pick a team. SunnyHome shows that team's things."
  -
    type: paragraph
    content:
      -
        type: text
        text: "Check which team you're on before you add or change anything. The HTTP API and connected AI assistants use your current team too. If you ask an assistant to switch teams, your team in the web app switches as well. See "
      -
        type: text
        text: 'Connect an AI Assistant'
        marks:
          -
            type: link
            attrs:
              href: /docs/ai-assistants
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
        text: 'Create a team'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Start from the team switcher or from '
      -
        type: text
        text: 'Settings → Teams'
        marks:
          -
            type: bold
      -
        type: text
        text: ':'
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
                text: 'Select '
              -
                type: text
                text: 'New team'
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
                text: 'Enter a team name.'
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
                text: 'Create team'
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
        text: "You become the team's "
      -
        type: text
        text: Owner
        marks:
          -
            type: bold
      -
        type: text
        text: ', and SunnyHome switches you to it.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Invite someone'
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
                text: 'Settings → Teams'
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
                text: 'Open your team.'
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
                text: 'Invite member'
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
                text: 'Enter their email address and choose '
              -
                type: text
                text: Admin
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' or '
              -
                type: text
                text: Member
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
                text: 'Send invitation'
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
        text: "Invitations last three days. The person has to sign in with the email address you invited, and verify it. They'll see the invitation on their "
      -
        type: text
        text: Dashboard
        marks:
          -
            type: bold
      -
        type: text
        text: ', or in the mobile app on '
      -
        type: text
        text: Summary
        marks:
          -
            type: bold
      -
        type: text
        text: ' and in '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ', where they can accept or decline it. Once they accept, SunnyHome switches them to your team.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "To take back an invitation that hasn't been accepted, cancel it on the team's settings page."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: Roles
  -
    type: table
    content:
      -
        type: tableRow
        content:
          -
            type: tableHeader
            content:
              -
                type: text
                text: Role
          -
            type: tableHeader
            content:
              -
                type: text
                text: 'What they can do'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: Owner
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Everything: change roles, hand over ownership, remove members, manage the kiosk and its paired displays, and delete the team.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: Admin
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Rename the team, send and cancel invitations, and manage the kiosk and its paired displays.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: Member
          -
            type: tableCell
            content:
              -
                type: text
                text: "Use everything the household shares (recipes, inventory, routines, lists, calendar feeds), and change the kiosk's screensaver, return-to-calendar, and night mode settings. Members can't change the team or who's in it."
  -
    type: paragraph
    content:
      -
        type: text
        text: "The owner can change anyone else's role or remove them. Nobody can change or remove the owner."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Hand over ownership'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'On any team except your personal one, the owner can choose '
      -
        type: text
        text: 'Make owner'
        marks:
          -
            type: bold
      -
        type: text
        text: " next to another member on the team's settings page. That person becomes the owner, and you become an "
      -
        type: text
        text: Admin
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
        text: 'To '
      -
        type: text
        text: 'delete your account'
        marks:
          -
            type: link
            attrs:
              href: '/docs/account-and-security#delete-your-account'
      -
        type: text
        text: ' while you own a shared team with other members in it, hand over ownership or remove those members first.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Download your household'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Anyone on a team can download a copy of everything in it:'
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
                text: 'Settings → Teams'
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
                text: 'Open the team.'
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
                text: 'Download your household'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', select '
              -
                type: text
                text: 'Email me a download link'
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
        text: "SunnyHome builds a zip file and emails you a link when it's ready. The link only works while you're signed in, and it lasts 7 days before the file is deleted. You can ask for up to 3 downloads of a team a day. If something goes wrong, SunnyHome emails you, and that try doesn't count."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The zip holds:'
  -
    type: table
    content:
      -
        type: tableRow
        content:
          -
            type: tableHeader
            content:
              -
                type: text
                text: File
          -
            type: tableHeader
            content:
              -
                type: text
                text: "What's in it"
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: household.json
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Everything in one file: the team, its members, recipes, lists, routines and their history, inventory, and calendar names.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: recipes/
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'One file per recipe in the '
              -
                type: text
                text: 'schema.org Recipe'
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://schema.org/Recipe'
              -
                type: text
                text: " format, which many recipe apps can import, with the recipe's photo beside it."
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: lists.csv
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Every list item, ready to open in a spreadsheet.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: routine-history.csv
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Every past day of each routine: which steps were done, when, and by whom.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: inventory.csv
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Every place, storage spot, and thing, with where it lives and its details.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: inventory/photos/
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Photos of your things, named after them.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Every list and routine is included, with who it belongs to. Calendars only appear by name and color; their private feed addresses are left out. Recently deleted recipes and things aren't included."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'You can also ask a '
      -
        type: text
        text: 'connected AI assistant'
        marks:
          -
            type: link
            attrs:
              href: /docs/ai-assistants
      -
        type: text
        text: ' to start a download. The link still goes to your email.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Leave a team'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Admins and members can leave any team except their personal one. Use '
      -
        type: text
        text: 'Leave team'
        marks:
          -
            type: bold
      -
        type: text
        text: ' in '
      -
        type: text
        text: 'Settings → Teams'
        marks:
          -
            type: bold
      -
        type: text
        text: ', or in the mobile app open the team in '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ' and choose '
      -
        type: text
        text: Leave
        marks:
          -
            type: bold
      -
        type: text
        text: '. You go back to your personal team and lose access to the one you left.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "You can't leave or delete your personal team."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Delete a team'
  -
    type: paragraph
    content:
      -
        type: text
        text: "The owner can delete any team except their personal one, from its settings page in the web app. Type the team's exact name to confirm. Everything the team shared is deleted, and everyone's membership ends. Anyone using the team at the time is moved to another of their teams, usually their personal one."
  -
    type: set
    attrs:
      id: MEdW9jRh
      values:
        type: callout
        kind: danger
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Deleting a team can't be undone. Read the confirmation carefully before you go ahead."
---
