---
id: 473895fe-42c8-47bd-a7bd-ec1a2a2c350d
blueprint: doc
title: Recipes
description: 'Build a shared cookbook, import recipes, cook hands-free with timers and serving scaling, and share recipes with other households.'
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
        text: "Recipes are stored in the current team's cookbook. Everyone on the team shares the same collection, while each team keeps its own separate cookbook."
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
                text: ' from the main sidebar.'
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
                text: 'Enter a name and any details you want to keep, such as '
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
                text: ', and '
              -
                type: text
                text: Nutrition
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
                text: 'Optionally add a JPG or PNG photo up to 10 MB.'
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
        text: 'Only the name is required. You can return later and select '
      -
        type: text
        text: Edit
        marks:
          -
            type: bold
      -
        type: text
        text: ' on the recipe page to fill in or change the other fields.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Organize ingredients and instructions with headings'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'In both '
      -
        type: text
        text: Ingredients
        marks:
          -
            type: bold
      -
        type: text
        text: ' and '
      -
        type: text
        text: Instructions
        marks:
          -
            type: bold
      -
        type: text
        text: ', enter one item or step per line. Start a line with '
      -
        type: text
        text: '#'
        marks:
          -
            type: code
      -
        type: text
        text: ' (for example, '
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
        text: ') to add a section heading that groups the lines below it.'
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
        text: 'On the Add Recipe or Edit Recipe screen, paste a recipe URL into '
      -
        type: text
        text: Source
        marks:
          -
            type: bold
      -
        type: text
        text: ' and select the import button at the end of the field. SunnyHome fills in the fields it can read from the page.'
  -
    type: set
    attrs:
      id: hjh0EHct
      values:
        type: callout
        kind: important
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Review the imported ingredients, instructions, times, and servings before saving. Recipe websites format their pages differently, so some information may be missing or need cleanup. You can still enter the recipe manually if importing fails.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The '
      -
        type: text
        text: Source
        marks:
          -
            type: bold
      -
        type: text
        text: ' field can also hold plain text, such as the name of a cookbook or the person who shared the recipe.'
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
        text: 'Open any recipe that has ingredients or instructions and select '
      -
        type: text
        text: Cook
        marks:
          -
            type: bold
      -
        type: text
        text: ' to switch into a kitchen-friendly view.'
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
                text: 'Screen stays awake:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " Requests your browser's wake lock so the display does not dim while your hands are busy."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Scale servings:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' When the recipe has a numeric serving count, use '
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
                text: ' under '
              -
                type: text
                text: Servings
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (1 to 999) to scale parsed ingredient quantities automatically.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Check off ingredients & steps:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Tap ingredients to mark them ready, and select any step to highlight it as your current step while dimming earlier ones.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Built-in step timers:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Durations in instruction text (up to 4 hours) appear as one-tap '
              -
                type: text
                text: 'Start timer'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' buttons. Finishing timers play a chime and show an alert.'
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
                text: ' when you are finished.'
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
                text: 'Screen stays awake:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Displays '
              -
                type: text
                text: 'Screen stays on'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' until you exit, and saves your progress locally for 12 hours (even offline).'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Prep & Cook tabs:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Switch between '
              -
                type: text
                text: Prep
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (servings scaler and checkable ingredients) and '
              -
                type: text
                text: Cook
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' (focused step cards with '
              -
                type: text
                text: 'Previous step'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' / '
              -
                type: text
                text: Next
                marks:
                  -
                    type: bold
              -
                type: text
                text: controls).
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Step timers & Live Activities:'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' Detected durations (up to 4 hours) start timers that schedule a local notification when time is up. On '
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
                text: ' on your Lock Screen and Dynamic Island.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Find, remix, and organize recipes'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The '
      -
        type: text
        text: Recipes
        marks:
          -
            type: bold
      -
        type: text
        text: ' screen lets you search by recipe name and sort the '
      -
        type: text
        text: Name
        marks:
          -
            type: bold
      -
        type: text
        text: "column. It also shows each recipe's source and total time when available."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Open a recipe to view its full details. Top-level buttons let you '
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
        text: ', or '
      -
        type: text
        text: Edit
        marks:
          -
            type: bold
      -
        type: text
        text: ', and the '
      -
        type: text
        text: …
        marks:
          -
            type: bold
      -
        type: text
        text: ' menu adds '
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
                text: Remix
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' creates a separate copy in the same cookbook with “(Remix)” added to its name and links it to the original ('
              -
                type: text
                text: 'Remixed from'
                marks:
                  -
                    type: bold
              -
                type: text
                text: ' / '
              -
                type: text
                text: Remixes
                marks:
                  -
                    type: bold
              -
                type: text
                text: ') so you can experiment without changing the original recipe.'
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
                text: ' copies the recipe (including its photo and tags) into another team you belong to.'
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
                text: ' updates the recipe.'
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
                text: ' removes the recipe from the cookbook (deleting an original recipe does not delete its remixes).'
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
                text: ' from its '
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
                text: 'Copy the generated link and send it to the person who needs it.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Anyone with the link can view the recipe without joining your team. A signed-in SunnyHome user can select '
      -
        type: text
        text: 'Add to My Team'
        marks:
          -
            type: bold
      -
        type: text
        text: ' to save a copy (including its tags and photo) to their current cookbook.'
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
        text: ' off when the link should stop working.'
  -
    type: set
    attrs:
      id: eDNHawK4
      values:
        type: callout
        kind: warning
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A public recipe link is not access-controlled. Do not include private information in a recipe you share publicly.'
---
