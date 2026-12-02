<x-layout>
  <x-home.hero />
  <x-home.tools :technologies="$featuredTechnologies" />
  <x-home.service :services="$services" />
  <x-home.project :portos="$portos" :tech-map="$techMap" />
  <x-home.faq :faqs="$faqs" />
  <x-home.contact
    email="olympusproject5@gmail.com"
    phone="+62 8594 7582 570"
    whatsapp="+6285947582570"
  />
</x-layout>
