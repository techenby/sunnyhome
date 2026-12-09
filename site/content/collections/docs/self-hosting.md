---
id: a53076d0-7991-4dca-9577-c250c4be288f
blueprint: doc
title: 'Host your own SunnyHome'
description: 'Run your own copy of SunnyHome on Laravel Cloud instead of using sunnyhome.app.'
nav_title: 'Host your own'
icon: server-stack
color: gray
group: more
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: "SunnyHome is open source, so you don't have to keep your household on sunnyhome.app. This guide walks through running your own copy on "
      -
        type: text
        text: 'Laravel Cloud'
        marks:
          -
            type: link
            attrs:
              href: 'https://cloud.laravel.com'
      -
        type: text
        text: ', the same host sunnyhome.app uses.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Your copy is just the app. The sunnyhome.app website, with its landing page, privacy policy, terms, and costs page, isn't part of it. Your site's address takes people to the login page, or to their dashboard once they're signed in, and it asks search engines not to index it."
  -
    type: paragraph
    content:
      -
        type: text
        text: "You'll need:"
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
                text: 'A GitHub account to fork the repository.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A Laravel Cloud account.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A '
              -
                type: text
                text: 'Flux Pro'
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://fluxui.dev'
              -
                type: text
                text: " license. SunnyHome's interface is built with Flux Pro, and the build can't install it without a license."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "A domain name, if you don't want to use the address Cloud gives you."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'An email provider that supports SMTP, such as Resend, Postmark, or Amazon SES, so invitations and password resets reach people.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If you want to run SunnyHome on your own computer to change the code, see '
      -
        type: text
        text: 'Local Development'
        marks:
          -
            type: link
            attrs:
              href: 'https://github.com/techenby/sunnyhome/blob/main/docs/local-development.md'
      -
        type: text
        text: ' instead.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Fork the repository'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Fork '
      -
        type: text
        text: techenby/sunnyhome
        marks:
          -
            type: link
            attrs:
              href: 'https://github.com/techenby/sunnyhome'
      -
        type: text
        text: ' on GitHub. Cloud deploys from your fork, so you choose when to take new changes.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The repository holds two apps. The web app, which is everything this guide sets up, lives in the '
      -
        type: text
        text: web
        marks:
          -
            type: code
      -
        type: text
        text: ' folder.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Create the application'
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
                text: "In Laravel Cloud, create an application from your fork's repository."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'When Cloud asks which directory holds the app, choose '
              -
                type: text
                text: web
                marks:
                  -
                    type: code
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
                text: 'Pick a region close to your household.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Cloud creates a '
      -
        type: text
        text: production
        marks:
          -
            type: code
      -
        type: text
        text: ' environment that deploys from your default branch. Turn on push to deploy if you want every push to that branch to go live.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Add a database'
  -
    type: paragraph
    content:
      -
        type: text
        text: "SunnyHome runs on PostgreSQL. On the environment's canvas, select "
      -
        type: text
        text: 'Add database'
        marks:
          -
            type: bold
      -
        type: text
        text: ' and create a '
      -
        type: text
        text: 'Laravel Serverless Postgres'
        marks:
          -
            type: bold
      -
        type: text
        text: ' database.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Serverless Postgres can scale to zero, so you only pay for the time it's awake. sunnyhome.app uses a 60-second sleep timer. See "
      -
        type: text
        text: 'keep costs down'
        marks:
          -
            type: link
            attrs:
              href: '#keep-costs-down'
      -
        type: text
        text: ' for how a kiosk affects this.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Add file storage'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Photos of recipes and inventory items are stored as files, and Cloud's servers don't keep files between deployments. Select "
      -
        type: text
        text: 'Add bucket'
        marks:
          -
            type: bold
      -
        type: text
        text: ', create a '
      -
        type: text
        text: 'Laravel Object Storage'
        marks:
          -
            type: bold
      -
        type: text
        text: ' bucket, name its disk '
      -
        type: text
        text: private
        marks:
          -
            type: code
      -
        type: text
        text: ', and make it the default disk.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Make the bucket '
      -
        type: text
        text: private
        marks:
          -
            type: bold
      -
        type: text
        text: '. SunnyHome shows photos through links that expire after 30 minutes, so the files never need to be public.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Set environment variables'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Open the environment's settings and add these variables. Cloud sets "
      -
        type: text
        text: APP_URL
        marks:
          -
            type: code
      -
        type: text
        text: ' and the database, storage, and queue variables itself, and variables you add take priority over the ones it sets.'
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
                text: Variable
          -
            type: tableHeader
            content:
              -
                type: text
                text: Value
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: APP_NAME
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: SunnyHome
                marks:
                  -
                    type: code
              -
                type: text
                text: ", or whatever you'd like the app to be called."
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: APP_ENV
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: production
                marks:
                  -
                    type: code
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: APP_DEBUG
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'false'
                marks:
                  -
                    type: code
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: SESSION_DRIVER
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: database
                marks:
                  -
                    type: code
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: private
                marks:
                  -
                    type: code
              -
                type: text
                text: ", the bucket's disk name."
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: PASSPORT_PRIVATE_KEY
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'See '
              -
                type: text
                text: 'create the AI assistant keys'
                marks:
                  -
                    type: link
                    attrs:
                      href: '#create-the-ai-assistant-keys'
              -
                type: text
                text: .
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: PASSPORT_PUBLIC_KEY
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'See '
              -
                type: text
                text: 'create the AI assistant keys'
                marks:
                  -
                    type: link
                    attrs:
                      href: '#create-the-ai-assistant-keys'
              -
                type: text
                text: .
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: FLUX_USERNAME
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'The email address on your Flux license.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: FLUX_LICENSE_KEY
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'Your Flux license key.'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: MAIL_MAILER
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: smtp
                marks:
                  -
                    type: code
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: MAIL_HOST
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: MAIL_PORT
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: MAIL_USERNAME
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: MAIL_PASSWORD
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: "Your email provider's SMTP settings."
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: MAIL_FROM_ADDRESS
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: MAIL_FROM_NAME
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'The address and name emails come from.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "If the environment doesn't already have an "
      -
        type: text
        text: APP_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ', create one by running '
      -
        type: text
        text: 'php artisan key:generate --show'
        marks:
          -
            type: code
      -
        type: text
        text: ' in a local copy of SunnyHome and add the result as '
      -
        type: text
        text: APP_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ". Keep it the same from then on: SunnyHome uses it to encrypt two-factor secrets and calendar feed addresses, so a new key on its own can't read them."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If you do need a new key, move the old one into '
      -
        type: text
        text: APP_PREVIOUS_KEYS
        marks:
          -
            type: code
      -
        type: text
        text: ' (a comma-separated list) when you set the new '
      -
        type: text
        text: APP_KEY
        marks:
          -
            type: code
      -
        type: text
        text: '. SunnyHome can then still read everything saved with the old key.'
  -
    type: paragraph
    content:
      -
        type: text
        text: LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK
        marks:
          -
            type: code
      -
        type: text
        text: " keeps a photo in the bucket between choosing it and saving the form, so it isn't lost if Cloud replaces the server in between."
  -
    type: paragraph
    content:
      -
        type: text
        text: SESSION_DRIVER
        marks:
          -
            type: code
      -
        type: text
        text: ' must be '
      -
        type: text
        text: database
        marks:
          -
            type: code
      -
        type: text
        text: '. With cookie sessions, the page where you allow an AI assistant to connect stores more than a browser cookie can hold, and selecting '
      -
        type: text
        text: 'Allow access'
        marks:
          -
            type: bold
      -
        type: text
        text: ' fails.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If you use Resend, you can skip the SMTP settings: set '
      -
        type: text
        text: MAIL_MAILER
        marks:
          -
            type: code
      -
        type: text
        text: ' to '
      -
        type: text
        text: resend
        marks:
          -
            type: code
      -
        type: text
        text: ' and '
      -
        type: text
        text: RESEND_API_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ' to your Resend API key instead.'
  -
    type: heading
    attrs:
      level: 3
    content:
      -
        type: text
        text: 'Create the AI assistant keys'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The '
      -
        type: text
        text: 'AI assistant connection'
        marks:
          -
            type: link
            attrs:
              href: /docs/ai-assistants
      -
        type: text
        text: ' signs its tokens with a pair of keys. Without them, every assistant request fails.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'In a local copy of SunnyHome, run:'
  -
    type: codeBlock
    attrs:
      language: bash
    content:
      -
        type: text
        text: |
          php artisan passport:keys
  -
    type: paragraph
    content:
      -
        type: text
        text: 'This writes '
      -
        type: text
        text: storage/oauth-private.key
        marks:
          -
            type: code
      -
        type: text
        text: ' and '
      -
        type: text
        text: storage/oauth-public.key
        marks:
          -
            type: code
      -
        type: text
        text: '. Copy the full contents of each file, including the first and last lines, into '
      -
        type: text
        text: PASSPORT_PRIVATE_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ' and '
      -
        type: text
        text: PASSPORT_PUBLIC_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ". Keep the private key secret, and don't commit either file."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Set the build and deploy commands'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Open the environment's "
      -
        type: text
        text: Deployments
        marks:
          -
            type: bold
      -
        type: text
        text: ' settings.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Cloud writes your variables to a '
      -
        type: text
        text: .env
        marks:
          -
            type: code
      -
        type: text
        text: " file during the build but doesn't make them available to the build's shell, so the build reads the Flux license from that file before installing anything. Replace the build commands with the ones sunnyhome.app uses:"
  -
    type: codeBlock
    attrs:
      language: bash
    content:
      -
        type: text
        text: |
          composer config http-basic.composer.fluxui.dev "$(grep -m1 '^FLUX_USERNAME=' .env | cut -d= -f2- | tr -d '"')" "$(grep -m1 '^FLUX_LICENSE_KEY=' .env | cut -d= -f2- | tr -d '"')"

          composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

          npm ci --audit false
          npm run build
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Set the deploy command to:'
  -
    type: codeBlock
    attrs:
      language: bash
    content:
      -
        type: text
        text: |
          php artisan migrate --force
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Turn on the scheduler and add a queue'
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
                text: 'Select the App cluster on the canvas and turn on '
              -
                type: text
                text: Scheduler
                marks:
                  -
                    type: bold
              -
                type: text
                text: '. It refreshes connected calendar feeds every 15 minutes, and each night it prepares the next week of routines, clears expired sign-in tokens, and removes expired team invitations. Cloud wakes a sleeping app to run it.'
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'On the canvas, select '
              -
                type: text
                text: 'Add compute → Managed queue'
                marks:
                  -
                    type: bold
              -
                type: text
                text: " and choose a Flex size. Team invitation emails and household downloads are sent from the queue, so they won't go out without it. Cloud points SunnyHome at the queue for you. A household download can take up to about 3 minutes, so keep the queue's visibility timeout at 180 seconds or more."
  -
    type: paragraph
    content:
      -
        type: text
        text: "A managed queue runs on its own compute, sleeps when there's nothing to do, and wakes when a job arrives, so invitations go out even while the app is asleep. Cloud bills it separately for worker time and queue operations."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: Deploy
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Deploy the environment. When it finishes, open your site and select '
      -
        type: text
        text: Register
        marks:
          -
            type: bold
      -
        type: text
        text: ' to create your account. Everyone in your household registers on your site the same way, and you can invite them to your team from '
      -
        type: text
        text: 'Teams and Households'
        marks:
          -
            type: link
            attrs:
              href: /docs/teams
      -
        type: text
        text: .
  -
    type: paragraph
    content:
      -
        type: text
        text: "To use your own domain, add it under the environment's "
      -
        type: text
        text: 'Network settings'
        marks:
          -
            type: bold
      -
        type: text
        text: 'and deploy again.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Optional services'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'These features turn on when their keys are set. Everything else works without them.'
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
                text: Variable
          -
            type: tableHeader
            content:
              -
                type: text
                text: 'Used for'
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: OPENWEATHER_API_KEY
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'The weather tile on the kiosk, from '
              -
                type: text
                text: OpenWeather
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://openweathermap.org/api'
              -
                type: text
                text: .
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: MAPBOX_API_KEY
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: "Address suggestions when you set the kiosk's location, from "
              -
                type: text
                text: Mapbox
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://www.mapbox.com'
              -
                type: text
                text: .
      -
        type: tableRow
        content:
          -
            type: tableCell
            content:
              -
                type: text
                text: SUNNY_WEBSITE_URL
                marks:
                  -
                    type: code
          -
            type: tableCell
            content:
              -
                type: text
                text: 'The address of a website about your copy, if you have one. The footer links to its '
              -
                type: text
                text: /privacy
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: /terms
                marks:
                  -
                    type: code
              -
                type: text
                text: ', '
              -
                type: text
                text: /delete-account
                marks:
                  -
                    type: code
              -
                type: text
                text: ', and '
              -
                type: text
                text: /costs
                marks:
                  -
                    type: code
              -
                type: text
                text: " pages, and search engines may index your copy's docs."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'sunnyhome.app also uses Bento for its mailing list. Leave the '
      -
        type: text
        text: 'BENTO_*'
        marks:
          -
            type: code
      -
        type: text
        text: "variables unset; SunnyHome skips Bento when they're empty."
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Keep costs down'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Cloud charges for the time your app and database are awake. Turn on '
      -
        type: text
        text: 'Scale to zero'
        marks:
          -
            type: bold
      -
        type: text
        text: " for the App cluster and keep the database's sleep timer short so both sleep when nobody is using SunnyHome."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A kiosk display keeps things awake. It refreshes its data every ten minutes, which wakes the app and the database each time. On sunnyhome.app, the kiosk is the biggest part of the bill. See '
      -
        type: text
        text: 'what sunnyhome.app costs'
        marks:
          -
            type: link
            attrs:
              href: 'https://sunnyhome.app/costs'
      -
        type: text
        text: ' for real numbers.'
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Connect AI assistants and the mobile app'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'AI assistants connect to your site the same way they connect to sunnyhome.app. Follow '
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
        text: "and use the MCP server address shown on your site's "
      -
        type: text
        text: 'Settings → API tokens'
        marks:
          -
            type: bold
      -
        type: text
        text: page.
  -
    type: paragraph
    content:
      -
        type: text
        text: "The SunnyHome mobile app can't connect to your site. The copy we publish only talks to sunnyhome.app, and there's no setting to change that. To use the mobile app with your own server, you'd need to build it yourself from the "
      -
        type: text
        text: mobile
        marks:
          -
            type: code
      -
        type: text
        text: ' folder with '
      -
        type: text
        text: SUNNY_API_URL
        marks:
          -
            type: code
      -
        type: text
        text: " set to your site's address followed by "
      -
        type: text
        text: /api
        marks:
          -
            type: code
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
        text: 'Keep your copy up to date'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'When SunnyHome changes, sync your fork with the original repository on GitHub. If push to deploy is on, Cloud deploys the update and runs any new database migrations.'
---
