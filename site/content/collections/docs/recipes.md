---
id: 41b64a75-8a2c-4700-afe0-8386fa09878f
blueprint: doc
title: Recipes
description: 'Keep a family cookbook, import recipes from websites, cook with timers and scaled servings, and share recipes by link.'
icon: book-open
color: coral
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
        text: 'Each team has its own cookbook, and everyone on the team shares it.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Add a recipe'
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
                text: Recipes
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' in the sidebar and select '
              -
                type: text
                text: 'Add recipe'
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
                text: 'Give it a '
              -
                type: text
                text: Name
                marks:
                  -
                    type: bold
              -
                type: text
                text: '. Everything else is optional: '
              -
                type: text
                text: Tags
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Servings
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Prep Time'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Cook Time'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: 'Total Time'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Description
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Ingredients
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Instructions
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Notes
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', '
              -
                type: text
                text: Nutrition
                marks:
                  -
                    type: bold
              -
                type: text
                text: ', and a '
              -
                type: text
                text: Photo
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (JPG or PNG, up to 10 MB).'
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
                text: 'Create Recipe'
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
        text: 'You can fill in the rest later with '
      -
        type: text
        text: Edit
        marks:
          -
            type: bold
      -
        type: text
        text: " on the recipe's page."
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Group ingredients and steps'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Put one ingredient or step on each line. To add a heading, start a line with '
      -
        type: text
        text: '#'
        marks:
          -
            type: code
      -
        type: text
        text: ', like '
      -
        type: text
        text: '# Sauce'
        marks:
          -
            type: code
      -
        type: text
        text: ' or '
      -
        type: text
        text: '# Topping'
        marks:
          -
            type: code
      -
        type: text
        text: '. The lines below it go under that heading.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Import from a website'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Paste the recipe's web address into "
      -
        type: text
        text: 'Source (URL or text)'
        marks:
          -
            type: bold
      -
        type: text
        text: ', then select the download button at the end of the field. SunnyHome fills in whatever it can read from the page, including the photo when the site has one. The photo is saved with the recipe when you save it.'
  -
    type: set
    attrs:
      id: naux3qNR
      values:
        type: callout
        kind: important
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Check the ingredients, steps, times, and servings before you save. Every recipe site is laid out differently, so something may be missing or need tidying. If the import doesn't work, you can type the recipe in yourself."
  -
    type: paragraph
    content:
      -
        type: text
        text: Source
        marks:
          -
            type: bold
      -
        type: text
        text: ' can also be plain text, like the name of a cookbook or the person who gave you the recipe.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Cook mode'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open a recipe with ingredients or steps and select '
      -
        type: text
        text: Cook
        marks:
          -
            type: bold
      -
        type: text
        text: ' for a view made for the kitchen.'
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
                text: 'Your screen stays on while you cook.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'If the recipe has a number of servings, use '
              -
                type: text
                text: −
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and '
              -
                type: text
                text: +
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' to scale the ingredient amounts.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Tap ingredients to check them off, and tap a step to mark where you are.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Times in the steps, up to 4 hours, turn into '
              -
                type: text
                text: 'Start timer'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' buttons. When a timer ends, it chimes and shows a message that stays until you close it.'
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
                text: 'Exit cook mode'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " when you're done."
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Mobile app'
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
                text: 'Your screen stays on while you cook, and the app remembers where you were for 12 hours, even without a connection.'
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
                text: ' has the servings and the ingredients to check off. '
              -
                type: text
                text: Cook
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' shows one step at a time, with buttons to go back and forward.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Times in the steps, up to 4 hours, turn into timers that notify you when they end.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Find, remix, and copy recipes'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'On the '
      -
        type: text
        text: Recipes
        marks:
          -
            type: bold
      -
        type: text
        text: ' page, search by name or sort by name. Each recipe shows its source and total time if it has them.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "A recipe's page has "
      -
        type: text
        text: Cook
        marks:
          -
            type: bold
      -
        type: text
        text: ', '
      -
        type: text
        text: Remix
        marks:
          -
            type: bold
      -
        type: text
        text: ', and '
      -
        type: text
        text: Edit
        marks:
          -
            type: bold
      -
        type: text
        text: ' buttons. Its '
      -
        type: text
        text: …
        marks:
          -
            type: bold
      -
        type: text
        text: ' menu has '
      -
        type: text
        text: Share
        marks:
          -
            type: bold
      -
        type: text
        text: ', '
      -
        type: text
        text: 'Copy to Team'
        marks:
          -
            type: bold
      -
        type: text
        text: ', and '
      -
        type: text
        text: Delete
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
                text: Remix
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' makes your own copy to experiment with, named "(Remix)", without changing the original. Each one links back to the other under '
              -
                type: text
                text: 'Remixed from'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' and '
              -
                type: text
                text: Remixes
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
                text: 'Copy to Team'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " copies the recipe, with its photo and tags, to another team you're in."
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
                text: ' removes the recipe for everyone on the team. Its remixes stay.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Share a recipe by link'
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
                text: 'Open the recipe and choose '
              -
                type: text
                text: Share
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' from the '
              -
                type: text
                text: …
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' menu.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Turn on '
              -
                type: text
                text: 'Public Link'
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
                text: 'Copy the link and send it.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Anyone with the link can see the recipe without an account. If they use SunnyHome, they can select '
      -
        type: text
        text: 'Add to My Team'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to save a copy, with its photo and tags, to their own cookbook.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Turn '
      -
        type: text
        text: 'Public Link'
        marks:
          -
            type: bold
      -
        type: text
        text: ' off to make the link stop working.'
  -
    type: set
    attrs:
      id: w5sAeIDZ
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: "Anyone who has the link can see the recipe, so don't put anything private in a recipe you share."
---
