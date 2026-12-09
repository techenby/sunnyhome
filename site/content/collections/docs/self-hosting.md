---
id: 863aa2af-714e-4a25-9de3-ff98a1af7ed4
blueprint: doc
title: 'Host your own SunnyHome'
description: "Run your own copy of SunnyHome on Laravel Cloud, so your household's data lives on a server you control."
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
        text: "SunnyHome is open source, so your household doesn't have to live on my.sunnyhome.app. This guide sets up your own copy on "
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
        text: ', the same host my.sunnyhome.app uses.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "Your copy is the app only. The sunnyhome.app website, with the docs, privacy policy, terms, and costs pages, isn't part of it, and neither is the repository's site folder, which builds that website. Your site's address opens the login page, or the dashboard once you're signed in, and it asks search engines not to index it."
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
                text: 'A GitHub account, to fork the repository.'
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
                text: " license. SunnyHome's screens are built with Flux Pro, and the build can't install it without one."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: "A domain name, if you don't want the address Cloud gives you."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'An email provider with SMTP, such as Resend, Postmark, or Amazon SES, so invitations and password resets reach people.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'To run SunnyHome on your own computer and change the code, see '
      -
        type: text
        text: 'Local development'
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
        text: ' on GitHub. Cloud deploys from your fork, so you decide when to take new changes.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'The repository has three folders: '
      -
        type: text
        text: web
        marks:
          -
            type: code
      -
        type: text
        text: ' is the app, '
      -
        type: text
        text: mobile
        marks:
          -
            type: code
      -
        type: text
        text: ' is the phone app, and '
      -
        type: text
        text: site
        marks:
          -
            type: code
      -
        type: text
        text: ' is the sunnyhome.app website. This guide only sets up '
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
                text: 'In Laravel Cloud, create an application from your fork.'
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
        text: "Serverless Postgres can sleep when nobody's using it, so you only pay while it's awake. my.sunnyhome.app uses a 60-second sleep timer. A kiosk changes this; see "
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
        text: .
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
        text: "Photos of recipes and inventory are stored as files, and Cloud's servers don't keep files between deployments. Select "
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
        text: ' and the database, storage, and queue variables for you. Anything you add here wins over what Cloud sets.'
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
                text: ", or whatever you'd like to call it."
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
        text: 'Why some of these matter:'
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
                text: SESSION_DRIVER
                marks:
                  -
                    type: code
              -
                type: text
                text: ' has to be '
              -
                type: text
                text: database
                marks:
                  -
                    type: code
              -
                type: text
                text: '. With cookie sessions, the page where you let an AI assistant connect stores more than a cookie can hold, and '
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
        type: listItem
        content:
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
                text: " keeps a photo in the bucket between choosing it and saving the form, so it isn't lost if Cloud swaps the server in between."
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'With Resend, you can skip the SMTP settings: set '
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
                text: ' to your Resend API key.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If the environment has no '
      -
        type: text
        text: APP_KEY
        marks:
          -
            type: code
      -
        type: text
        text: ' yet, run '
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
        text: ". Don't change it afterwards. SunnyHome uses it to encrypt two-factor secrets and calendar feed addresses, and a new key can't read them."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'If you ever have to replace the key, put the old one in '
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
        text: 'AI assistants'
        marks:
          -
            type: link
            attrs:
              href: /docs/ai-assistants
      -
        type: text
        text: ' sign in with tokens that need a pair of keys. Without them, every assistant request fails.'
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
        text: ". Copy each file's full contents, including the first and last lines, into "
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
        text: " file during the build, but the build's shell can't see them. So the first command reads the Flux license from that file before anything is installed. Replace the build commands with the ones my.sunnyhome.app uses:"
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
                text: '. It refreshes calendar feeds every 15 minutes. Each night it prepares the next week of routines and clears out expired sign-in tokens, team invitations, and kiosk pairing codes. Cloud wakes a sleeping app to run it.'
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
                text: " and choose a Flex size. Invitation emails and household downloads go out through the queue, so they won't be sent without it. Cloud connects SunnyHome to the queue for you. A household download can take up to about 3 minutes, so keep the queue's visibility timeout at 180 seconds or more."
  -
    type: paragraph
    content:
      -
        type: text
        text: "A managed queue runs on its own and sleeps when there's nothing to do, so invitations still go out while the app is asleep. Cloud bills it separately."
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
        text: "Deploy the environment. When it's done, open your site and select "
      -
        type: text
        text: Register
        marks:
          -
            type: bold
      -
        type: text
        text: ' to create your account. Everyone in your household registers on your site the same way, and you can invite them to your team; see '
      -
        type: text
        text: 'Teams and households'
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
        text: ' and deploy again.'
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
        text: 'These turn on when you set their keys. Everything else works without them.'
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
                text: 'The address of a website about your copy, if you have one. The logo links to it, and the footer links to its '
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
                text: ' pages. Those addresses on your copy redirect to the website.'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'my.sunnyhome.app also uses Bento for its newsletter. Leave the '
      -
        type: text
        text: 'BENTO_*'
        marks:
          -
            type: code
      -
        type: text
        text: 'variables empty and SunnyHome skips it.'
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
        text: " for the App cluster and keep the database's sleep timer short, so both sleep when nobody is using SunnyHome."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A kiosk keeps them awake. It refreshes every ten minutes, which wakes the app and the database each time. On my.sunnyhome.app, kiosks are the biggest part of the bill. See '
      -
        type: text
        text: 'what SunnyHome costs'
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
        text: 'AI assistants connect to your site the same way they connect to my.sunnyhome.app. Follow '
      -
        type: text
        text: 'Connect an AI assistant'
        marks:
          -
            type: link
            attrs:
              href: /docs/ai-assistants
      -
        type: text
        text: " and use the MCP server address on your site's "
      -
        type: text
        text: 'Settings → API Tokens'
        marks:
          -
            type: bold
      -
        type: text
        text: ' page.'
  -
    type: paragraph
    content:
      -
        type: text
        text: "The SunnyHome phone app can't connect to your site. It only talks to my.sunnyhome.app, and there's no setting to change that. On your own server, open your site in your phone's browser instead: the web app works on phones too. The kiosk is part of your site too, at /kiosk on your own address."
  -
    type: paragraph
    content:
      -
        type: text
        text: 'Letting the app connect to your own server is on the '
      -
        type: text
        text: roadmap
        marks:
          -
            type: link
            attrs:
              href: '/roadmap#later'
      -
        type: text
        text: '. To see what the app does, read '
      -
        type: text
        text: 'Mobile app'
        marks:
          -
            type: link
            attrs:
              href: /docs/mobile-app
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
