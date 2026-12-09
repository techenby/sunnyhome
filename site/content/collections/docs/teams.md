---
id: 9ff96e7a-7259-4721-805e-96cfa8c5e624
blueprint: doc
title: 'Teams and households'
description: 'Separate household data, invite people, manage roles, transfer ownership, download a copy, and leave or delete teams.'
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
        text: 'A team is a shared SunnyHome workspace. Recipes, inventory, routines, lists, calendar feeds, and kiosk settings belong to a team so different households or groups can keep their information separate.'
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
        text: ' team. You can also create or join other teams (each account can own up to 10 teams).'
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
        text: "Use the team switcher near the top of the main sidebar, then select the team you want to use. SunnyHome updates the page to show that team's information."
  -
    type: paragraph
    content:
      -
        type: text
        text: "Always check the current team before adding or editing shared information. API and MCP actions also use the account's currently selected team unless their documentation says otherwise. If you ask a connected AI assistant to switch teams, your current team in the web app changes too; see "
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
        text: 'You can create a team from the team switcher or from '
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
        text: "The creator becomes the team's "
      -
        type: text
        text: Owner
        marks:
          -
            type: bold
      -
        type: text
        text: ' and SunnyHome switches to the new team.'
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
                text: 'Open the team you manage.'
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
                text: "Enter the person's email address and choose "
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
        text: "Invitations expire after three days. The recipient must sign in with the same email address that received the invitation and verify it. Pending invitations appear automatically on the recipient's "
      -
        type: text
        text: Dashboard
        marks:
          -
            type: bold
      -
        type: text
        text: " (and in the mobile app's "
      -
        type: text
        text: Summary
        marks:
          -
            type: bold
      -
        type: text
        text: ' and '
      -
        type: text
        text: Settings
        marks:
          -
            type: bold
      -
        type: text
        text: ' screens), where they can accept or decline. After accepting, SunnyHome switches their account to the joined team.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "A pending invitation can be cancelled from the team's settings page."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Understand roles'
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
                text: Access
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
                text: 'Full control: manage member roles, transfer ownership, remove members, manage all kiosk settings and paired displays, and delete the team.'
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
                text: 'Can rename the team, create or cancel invitations, and manage all kiosk settings and paired displays.'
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
                text: 'Can use all shared household features (recipes, inventory, routines, lists, calendar feeds) and adjust kiosk screensaver, return-to-calendar, and night mode settings. Cannot manage team settings or members.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Only the '
      -
        type: text
        text: Owner
        marks:
          -
            type: bold
      -
        type: text
        text: " role is protected from reassignment or removal. Owners can change another person's role or remove them from the team."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Transfer ownership'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'On a non-personal team, the current '
      -
        type: text
        text: Owner
        marks:
          -
            type: bold
      -
        type: text
        text: " can transfer ownership to another member from the team's settings page by choosing "
      -
        type: text
        text: 'Make owner'
        marks:
          -
            type: bold
      -
        type: text
        text: ' for that member. The new owner gains full control, and the previous owner becomes an '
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
        text: 'If you want to '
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
        text: 'while you are the owner of a shared team that still has other members, you must transfer ownership or remove the remaining members first.'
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
        text: 'Any member can download a copy of everything in a team:'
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
        text: "SunnyHome prepares a zip file in the background and emails you a link when it's ready. The link only works while you're signed in, lasts 7 days, and then the file is deleted. You can ask for up to 3 downloads of a team a day. If something goes wrong, SunnyHome emails you instead, and that try doesn't count."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The zip contains:'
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
        text: 'Every list and routine is included, with the person it belongs to. Calendars are listed by name and color only: the private feed addresses are left out. Recently deleted recipes and things are not included.'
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
        text: ' to start a download. The link still comes to your email.'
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
        text: 'Members and Admins on a non-personal team can leave it from '
      -
        type: text
        text: 'Settings → Teams'
        marks:
          -
            type: bold
      -
        type: text
        text: '(or from '
      -
        type: text
        text: 'Team Settings'
        marks:
          -
            type: bold
      -
        type: text
        text: ' in the mobile app). Leaving switches your account back to your personal team and removes your access to the shared team.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Personal teams cannot be left or deleted.'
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
        text: "Team owners can delete a non-personal team from its settings page on the website. Type the team's exact name to confirm. Deleting a team permanently removes its shared data and deletes its memberships. Anyone who was actively using that team is switched to another available team, usually their personal team."
  -
    type: set
    attrs:
      id: stjTKDhx
      values:
        type: callout
        kind: danger
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Team deletion is destructive and cannot be undone. Review the confirmation carefully before continuing.'
---
