---
id: 02561bc7-4884-4d00-8d99-1da130f4dffa
blueprint: doc
title: 'Connect an AI assistant'
description: 'Let Claude, ChatGPT, or another AI assistant look things up and make changes in SunnyHome for you.'
icon: sparkles
color: gray
group: more
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: 'You can connect an AI assistant, like Claude or ChatGPT, to SunnyHome. Then you can ask it things like "What''s on today''s routine board?", "Add milk and eggs to the shopping list", or "Where are the camping lanterns?", and it answers from SunnyHome.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "An assistant acts as you, on the teams you belong to. It can't change your password, two-factor authentication, or account."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Connect an assistant'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'SunnyHome works with Claude, ChatGPT, Raycast, Claude Code, and any other app that can sign in to an MCP server with OAuth.'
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
                text: 'In SunnyHome, open '
              -
                type: text
                text: 'Settings → API Tokens'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and copy the address under '
              -
                type: text
                text: 'Connecting to the MCP server'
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
                text: 'In your assistant, add a custom connector or MCP server and paste the address.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'When the assistant asks you to sign in, log in to SunnyHome.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Check what the app is asking for, then select '
              -
                type: text
                text: 'Allow access'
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
        text: 'The app then shows up under '
      -
        type: text
        text: 'Connected apps'
        marks:
          -
            type: bold
      -
        type: text
        text: ' on the same page.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "The API tokens on that page are for developers using the HTTP API. They don't work for connecting an assistant."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Choose which team it works on'
  -
    type: paragraph
    content:
      -
        type: text
        text: "An assistant works on your current team, the one the team switcher shows. Your personal team is often empty, so if the assistant can't find your household's things, ask it which team it's on."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'You can ask it to switch teams. That switches your team in the web app too.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'You can also ask it to download a copy of the team. The link goes to your email, not to the assistant. See '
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
        text: .
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: Shortcuts
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Some assistants offer these as commands you can pick:'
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
                text: plan-meals
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": plans dinners for the next week (or up to 14 days) around your calendar, using your recipes. Once you confirm the plan, it adds the ingredients to your shopping list, or starts one if you don't have one."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: morning-check-in
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": sums up today's routines, calendar events, and open to-dos."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: find-item
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': finds where something is in your inventory.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'What it can do'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'An assistant can look things up and make changes for you:'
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
                text: Recipes
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': find and read recipes, add one or import it from a website, edit, delete, remix, copy to another team, and share.'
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
                text: ': find where things are, add and edit them, make copies, move them to another team, and delete or restore them.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Calendar
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': read events from your calendar feeds, and add, edit, or remove feeds.'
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
                text: ': read lists, add items, check them off, clear completed items, and reset a list.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Routines
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": read today's routines, check off steps, and create or edit routines."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: Teams
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': switch teams, rename a team, change team and kiosk settings, forget a paired kiosk, and download a copy of a team.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'It only ever moves or copies things to a team you belong to.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: "If it doesn't work"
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
                text: "The assistant says it isn't authorized"
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": disconnect it, then connect it again so it signs in afresh. An API token won't work here; assistants have to sign in."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Allowing access fails'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': start again from the assistant instead of reloading the old SunnyHome page. Each try needs a fresh sign-in page.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "It can't find your things"
                marks:
                  -
                    type: bold
              -
                type: text
                text: ": it's probably on another team. Ask which team it's using, and ask it to switch."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Calendar answers are slow'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ': events come straight from each calendar feed, so one slow feed slows the answer.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Disconnect an assistant'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open '
      -
        type: text
        text: 'Settings → API Tokens'
        marks:
          -
            type: bold
      -
        type: text
        text: ' and select '
      -
        type: text
        text: Disconnect
        marks:
          -
            type: bold
      -
        type: text
        text: ' next to the app under '
      -
        type: text
        text: 'Connected apps'
        marks:
          -
            type: bold
      -
        type: text
        text: '. It loses access right away. You can connect it again later.'
---
