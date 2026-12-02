/* ==========================================================================
   Phase 1 prototype — interactions & animations (vanilla JS, no deps).
   In the Laravel build these move to resources/js as small modules.
   ========================================================================== */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* private mode */ } },
  };

  /* ------------------------------------------------------------------
     1. Bangla dictionary. English lives in the HTML (works without JS);
        English strings are captured from the DOM at start-up.
     ------------------------------------------------------------------ */
  const BN = {
    'skip': 'মূল অংশে যান',
    'top.place': 'মেডিনোভা মালিবাগ · রুম-৬১০, লিফট-৫',
    'top.appt': 'অ্যাপয়েন্টমেন্ট:',
    'phone1': '০১৭৯০ ১১ ৮৮ ৫৫',
    'phone2': '০১৭৯০ ১১ ৮৮ ৬৬',
    'brand.name': 'অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন',
    'brand.sub': 'বক্ষব্যাধি, অ্যাজমা ও মেডিসিন বিশেষজ্ঞ',
    'nav.about': 'পরিচিতি', 'nav.services': 'চিকিৎসাসেবা', 'nav.chamber': 'চেম্বার',
    'nav.videos': 'ভিডিও', 'nav.reviews': 'রিভিউ', 'nav.faq': 'প্রশ্নোত্তর',
    'cta.book': 'অ্যাপয়েন্টমেন্ট নিন', 'cta.call': 'কল করুন',

    'hero.eyebrow': 'বক্ষব্যাধি, অ্যাজমা ও মেডিসিন বিশেষজ্ঞ',
    'hero.pre': 'অধ্যাপক ডাঃ',
    'hero.name': 'এ.কে.এম মোস্তফা <em>হোসেন</em>',
    'hero.role1': '<strong>পরিচালক (প্রাক্তন),</strong> জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল, ঢাকা',
    'hero.role2': '<strong>বিভাগীয় প্রধান,</strong> রেসপিরেটরি মেডিসিন (বক্ষব্যাধি মেডিসিন), ঢাকা মেডিকেল কলেজ ও হাসপাতাল',
    'hero.days': 'শনি – বৃহস্পতিবার · বিকাল ৪টা – রাত ৯টা',
    'hero.place': 'মেডিনোভা, মালিবাগ, ঢাকা',
    'deg.mbbs': 'এমবিবিএস', 'deg.dtcd': 'ডিটিসিডি', 'deg.md': 'এমডি (চেস্ট)',
    'deg.frcp': 'এফআরসিপি (এডিন)', 'deg.fccp': 'এফসিসিপি (আমেরিকা)', 'deg.fwho': 'এফডব্লিউএইচও (ব্যাংকক)',
    'badge.edin': 'এডিনবরা, যুক্তরাজ্য', 'badge.usa': 'যুক্তরাষ্ট্র',
    'lung.title': 'সহজ হোক প্রতিটি নিঃশ্বাস',
    'lung.text': 'অ্যাজমা, সিওপিডি ও ফুসফুসের রোগের বিশেষায়িত চিকিৎসা',

    'creds.eyebrow': 'যোগ্যতা',
    'creds.title': 'দেশে প্রশিক্ষিত, বিশ্বজুড়ে স্বীকৃত।',
    'creds.lead': 'বাংলাদেশে চিকিৎসা শিক্ষা, সঙ্গে এডিনবরা, যুক্তরাষ্ট্র ও বিশ্ব স্বাস্থ্য সংস্থা (ব্যাংকক) থেকে আন্তর্জাতিক ফেলোশিপ।',
    'stat.1': 'ডিগ্রি ও ফেলোশিপ', 'stat.2': 'আন্তর্জাতিক ফেলোশিপ', 'stat.3': 'রোগের চিকিৎসা', 'stat.4': 'সপ্তাহে চেম্বার দিন',
    'c1.full': 'ব্যাচেলর অব মেডিসিন অ্যান্ড ব্যাচেলর অব সার্জারি', 'c1.from': 'চিকিৎসা স্নাতক',
    'c2.full': 'ডিপ্লোমা ইন টিউবারকিউলোসিস অ্যান্ড চেস্ট ডিজিজেস', 'c2.from': 'স্নাতকোত্তর ডিপ্লোমা',
    'c3.full': 'ডক্টর অব মেডিসিন (বক্ষব্যাধি)', 'c3.from': 'স্নাতকোত্তর ডিগ্রি',
    'c4.full': 'ফেলো, রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা', 'c4.from': 'আন্তর্জাতিক ফেলোশিপ · এডিনবরা, যুক্তরাজ্য',
    'c5.full': 'ফেলো, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস', 'c5.from': 'আন্তর্জাতিক ফেলোশিপ · যুক্তরাষ্ট্র',
    'c6.full': 'বিশ্ব স্বাস্থ্য সংস্থা (WHO) ফেলোশিপ', 'c6.from': 'আন্তর্জাতিক ফেলোশিপ · ব্যাংকক, থাইল্যান্ড',
    'p1.label': 'পরিচালক (প্রাক্তন)', 'p1.title': 'জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল (NIDCH), ঢাকা',
    'p2.label': 'বিভাগীয় প্রধান, রেসপিরেটরি মেডিসিন', 'p2.title': 'ঢাকা মেডিকেল কলেজ ও হাসপাতাল, ঢাকা',

    'svc.eyebrow': 'চিকিৎসাসেবা',
    'svc.title': 'যেসব বিষয়ে চিকিৎসা ও পরামর্শ দেওয়া হয়',
    'svc.lead': 'ফুসফুস ও শ্বাসনালির রোগের বিশেষায়িত চিকিৎসা, সঙ্গে সাধারণ মেডিসিন।',
    'more': 'বিস্তারিত',
    's1.t': 'অ্যাজমা ও শ্বাসকষ্ট', 's1.d': 'অ্যাজমার সঠিক নির্ণয়, ইনহেলার পরিকল্পনা ও দীর্ঘমেয়াদি নিয়ন্ত্রণ।',
    's2.t': 'নিউমোনিয়া ও ফুসফুসের সংক্রমণ', 's2.d': 'নিউমোনিয়া ও বুকের সংক্রমণের পরীক্ষা ও চিকিৎসা।',
    's3.t': 'যক্ষ্মা (TB)', 's3.d': 'ফুসফুসের যক্ষ্মা নির্ণয় ও পূর্ণ মেয়াদি চিকিৎসা।',
    's4.t': 'দীর্ঘস্থায়ী কাশি', 's4.d': 'দীর্ঘদিনের কাশির প্রকৃত কারণ খুঁজে চিকিৎসা।',
    's5.t': 'সিওপিডি (COPD)', 's5.d': 'সিওপিডি রোগীদের শ্বাস-প্রশ্বাসের সহায়তা ও দীর্ঘমেয়াদি চিকিৎসা পরিকল্পনা।',
    's6.t': 'ব্রংকাইটিস ও শ্বাসনালির প্রদাহ', 's6.d': 'তীব্র ও দীর্ঘমেয়াদি ব্রংকাইটিসের চিকিৎসা।',
    's7.t': 'অ্যালার্জিজনিত শ্বাসতন্ত্রের সমস্যা', 's7.d': 'অ্যালার্জিজনিত শ্বাসকষ্টের কারণ নির্ণয় ও নিয়ন্ত্রণ।',
    's8.t': 'ফুসফুসে পানি জমা', 's8.d': 'প্লুরাল ইফিউশন বা ফুসফুসে পানি জমার কারণ নির্ণয় ও চিকিৎসা।',
    's9.t': 'শ্বাসতন্ত্রের দীর্ঘমেয়াদি রোগ', 's9.d': 'দীর্ঘমেয়াদি ফুসফুসের রোগের নিয়মিত ফলো-আপ ও পরিচর্যা।',
    's10.t': 'জ্বর ও অন্যান্য মেডিসিন রোগ', 's10.d': 'জ্বর ও অন্যান্য মেডিসিন রোগের চিকিৎসা।',

    'about.eyebrow': 'পরিচিতি',
    'about.title': 'বক্ষব্যাধি চিকিৎসায় নিবেদিত একটি পেশাজীবন',
    'about.p1': 'অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন একজন অভিজ্ঞ বক্ষব্যাধি (রেসপিরেটরি মেডিসিন) বিশেষজ্ঞ। তিনি জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতালের (NIDCH) পরিচালক এবং ঢাকা মেডিকেল কলেজ ও হাসপাতালের রেসপিরেটরি মেডিসিন বিভাগের প্রধান হিসেবে দায়িত্ব পালন করেছেন।',
    'about.p2': 'দেশে চিকিৎসা শিক্ষার পাশাপাশি তিনি রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস এবং বিশ্ব স্বাস্থ্য সংস্থা থেকে ফেলোশিপ অর্জন করেছেন।',
    'about.cta2': 'যোগ্যতা দেখুন',
    't1.l': 'চিকিৎসা শিক্ষা', 't1.t': 'এমবিবিএস, ডিটিসিডি ও এমডি (চেস্ট)', 't1.d': 'চিকিৎসা স্নাতক ডিগ্রির পর বক্ষব্যাধি বিষয়ে স্নাতকোত্তর প্রশিক্ষণ।',
    't2.l': 'আন্তর্জাতিক ফেলোশিপ', 't2.t': 'এফআরসিপি (এডিনবরা) · এফসিসিপি (আমেরিকা) · এফডব্লিউএইচও (ব্যাংকক)', 't2.d': 'চিকিৎসা ও বক্ষব্যাধি বিষয়ে শীর্ষস্থানীয় আন্তর্জাতিক প্রতিষ্ঠানের স্বীকৃতি।',
    't3.l': 'ঢাকা মেডিকেল কলেজ ও হাসপাতাল', 't3.t': 'বিভাগীয় প্রধান, রেসপিরেটরি মেডিসিন', 't3.d': 'বিভাগের বক্ষব্যাধি চিকিৎসা ও শিক্ষাদানে নেতৃত্ব।',
    't4.l': 'NIDCH, ঢাকা', 't4.t': 'পরিচালক (প্রাক্তন)', 't4.d': 'জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল — বক্ষব্যাধি চিকিৎসার দেশের বিশেষায়িত প্রতিষ্ঠান।',
    't5.l': 'বর্তমানে', 't5.t': 'মেডিনোভা, মালিবাগে চেম্বার', 't5.d': 'শনিবার থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা পর্যন্ত রোগী দেখেন।',

    'ch.eyebrow': 'চেম্বার',
    'ch.title': 'চেম্বারের ঠিকানা ও সময়',
    'ch.org': 'মেডিনোভা মেডিকেল সার্ভিসেস লিঃ — মালিবাগ শাখা',
    'ch.room': 'রুম-৬১০ (লিফট-৫)',
    'ch.addr': 'জেমকন বিজনেস সেন্টার (লিফটের ২-৬), ২৫৫, নিউ সার্কুলার রোড, মালিবাগ মোড়, ঢাকা-১২১৭',
    'ch.days': 'শনিবার – বৃহস্পতিবার',
    'ch.hours': 'বিকাল ৪টা – রাত ৯টা · শুক্রবার বন্ধ',
    'ch.hours2': 'শনি – বৃহস্পতিবার · বিকাল ৪টা – রাত ৯টা',
    'ch.serial': 'সিরিয়াল',
    'ch.call': 'সিরিয়ালের জন্য কল করুন',
    'ch.dir': 'দিকনির্দেশনা',
    'd.sat': 'শনি', 'd.sun': 'রবি', 'd.mon': 'সোম', 'd.tue': 'মঙ্গল', 'd.wed': 'বুধ', 'd.thu': 'বৃহঃ', 'd.fri': 'শুক্র',
    'map.road': 'নিউ সার্কুলার রোড', 'map.mor': 'মালিবাগ মোড়',
    'map.cap': 'জেমকন বিজনেস সেন্টার', 'map.sub': 'রুম-৬১০ · লিফট-৫ · মালিবাগ মোড়',

    'v.eyebrow': 'ভিডিও',
    'v.title': 'স্বাস্থ্য বিষয়ক আলোচনা ও সাক্ষাৎকার',
    'v.lead': 'ইউটিউব ও ফেসবুক থেকে নির্বাচিত ভিডিও। প্লে চাপলেই কেবল ভিডিও লোড হয়, তাই মোবাইল ডেটাতেও পেজ দ্রুত থাকে।',
    'v1.t': 'অ্যাজমা: কারণ, লক্ষণ ও নিয়ন্ত্রণ',
    'v2.t': 'সিওপিডি ও ধূমপান: যা জানা জরুরি',
    'v3.t': 'দীর্ঘস্থায়ী কাশি: কখন বিশেষজ্ঞ দেখাবেন',
    'v.meta': 'নমুনা শিরোনাম · আসল ভিডিও লিংক অ্যাডমিন প্যানেল থেকে যুক্ত হবে',

    'r.eyebrow': 'রিভিউ',
    'r.title': 'রোগীদের মতামত',
    'r.cta': 'গুগলে রিভিউ দেখুন',
    'r.text': 'গুগল বা ফেসবুক থেকে রোগীর অনুমতিসহ রিভিউ এখানে দেখানো হবে।',
    'r.who': 'রোগীর নাম',
    'r.g': 'নমুনা · গুগল রিভিউ',
    'r.f': 'নমুনা · ফেসবুক রিভিউ',

    'a.eyebrow': 'অ্যাপয়েন্টমেন্ট',
    'a.title': 'সিরিয়ালের অনুরোধ করুন',
    'a.lead': 'আপনার তথ্য পাঠান, আমাদের প্রতিনিধি কল করে আপনার সিরিয়াল নম্বর নিশ্চিত করবেন।',
    'a.or': 'অথবা সরাসরি কল করুন',
    'a.emergency': '<strong>জরুরি অবস্থা?</strong> সিরিয়ালের অপেক্ষা করবেন না — ৯৯৯-এ কল করুন অথবা নিকটস্থ হাসপাতালের জরুরি বিভাগে যান।',
    'f.name': 'পূর্ণ নাম', 'f.phone': 'মোবাইল নম্বর', 'f.age': 'বয়স', 'f.gender': 'লিঙ্গ',
    'f.select': 'নির্বাচন করুন', 'f.male': 'পুরুষ', 'f.female': 'নারী', 'f.other': 'অন্যান্য',
    'f.date': 'পছন্দের তারিখ', 'f.type': 'ভিজিটের ধরন', 'f.new': 'নতুন রোগী', 'f.follow': 'ফলো-আপ',
    'f.problem': 'প্রধান সমস্যা', 'f.ph': 'যেমন: ৩ সপ্তাহ ধরে কাশি, রাতে শ্বাসকষ্ট',
    'f.submit': 'অনুরোধ পাঠান', 'f.note': 'এটি একটি অনুরোধ, নিশ্চিত অ্যাপয়েন্টমেন্ট নয়।',
    'ok.t': 'অনুরোধ পাওয়া গেছে',
    'ok.d': 'এটি প্রোটোটাইপ — লাইভ সাইটে অনুরোধটি অ্যাডমিন প্যানেলে যাবে এবং প্রতিনিধি কল করে আপনার সিরিয়াল নিশ্চিত করবেন।',
    'ok.again': 'আরেকটি অনুরোধ পাঠান',

    'q.eyebrow': 'প্রশ্নোত্তর',
    'q.title': 'চেম্বারে আসার আগে',
    'q.lead': 'রোগীদের সবচেয়ে বেশি জিজ্ঞাসিত প্রশ্নের দ্রুত উত্তর।',
    'q1.q': 'কীভাবে সিরিয়াল নেব?',
    'q1.a': '০১৭৯০ ১১ ৮৮ ৫৫ অথবা ০১৭৯০ ১১ ৮৮ ৬৬ নম্বরে কল করুন, অথবা উপরের ফর্মে অনুরোধ পাঠান। প্রতিনিধি কল করে নিশ্চিত করবেন।',
    'q2.q': 'চেম্বার কখন খোলা থাকে?',
    'q2.a': 'শনিবার থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা পর্যন্ত। শুক্রবার চেম্বার বন্ধ।',
    'q3.q': 'চেম্বারটি ঠিক কোথায়?',
    'q3.a': 'রুম-৬১০ (লিফট-৫), জেমকন বিজনেস সেন্টার, ২৫৫ নিউ সার্কুলার রোড, মালিবাগ মোড়, ঢাকা-১২১৭।',
    'q4.q': 'সাথে কী আনতে হবে?',
    'q4.a': 'আগের প্রেসক্রিপশন, পরীক্ষার রিপোর্ট, এক্স-রে বা সিটি স্ক্যান ফিল্ম এবং বর্তমানে ব্যবহৃত ওষুধ বা ইনহেলার।',

    'ft.tag': 'বক্ষ, ফুসফুস ও শ্বাসনালির রোগের বিশেষায়িত চিকিৎসা।',
    'ft.links': 'দ্রুত লিংক', 'ft.chamber': 'চেম্বার', 'ft.follow': 'ফলো করুন',
    'ft.addr': 'মেডিনোভা মালিবাগ, রুম-৬১০ (লিফট-৫), ২৫৫ নিউ সার্কুলার রোড, ঢাকা-১২১৭',
    'ft.disc': 'এই ওয়েবসাইটের তথ্য সাধারণ সচেতনতার জন্য; এটি চিকিৎসকের পরামর্শের বিকল্প নয়।',
    'ab.call': 'কল', 'ab.book': 'সিরিয়াল',
  };

  const UI = {
    en: {
      open: 'Chamber open now · until 9 PM',
      laterToday: 'Opens today at 4 PM',
      tomorrow: 'Closed now · opens tomorrow at 4 PM',
      saturday: 'Closed today (Friday) · opens Saturday at 4 PM',
      satAfterThu: 'Closed now · opens Saturday at 4 PM',
      errName: 'Please enter the patient’s name.',
      errPhone: 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
      errDate: 'Please choose a date.',
      errPast: 'Please choose today or a later date.',
      errFriday: 'The chamber is closed on Friday. Please pick another day.',
      videoNote: 'On the live site, the YouTube / Facebook video plays here. Only this card loads the player.',
      langBtn: 'বাংলা',
      langLabel: 'বাংলায় দেখুন',
    },
    bn: {
      open: 'চেম্বার এখন খোলা · রাত ৯টা পর্যন্ত',
      laterToday: 'আজ বিকাল ৪টায় খুলবে',
      tomorrow: 'এখন বন্ধ · আগামীকাল বিকাল ৪টায় খুলবে',
      saturday: 'আজ শুক্রবার বন্ধ · শনিবার বিকাল ৪টায় খুলবে',
      satAfterThu: 'এখন বন্ধ · শনিবার বিকাল ৪টায় খুলবে',
      errName: 'অনুগ্রহ করে রোগীর নাম লিখুন।',
      errPhone: 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।',
      errDate: 'অনুগ্রহ করে একটি তারিখ বেছে নিন।',
      errPast: 'আজ বা পরের কোনো তারিখ বেছে নিন।',
      errFriday: 'শুক্রবার চেম্বার বন্ধ। অন্য দিন বেছে নিন।',
      videoNote: 'লাইভ সাইটে এখানে ইউটিউব / ফেসবুক ভিডিও চলবে। শুধু এই কার্ডেই প্লেয়ার লোড হয়।',
      langBtn: 'English',
      langLabel: 'View in English',
    },
  };

  let lang = 'en';
  const toBnDigits = (s) => String(s).replace(/\d/g, (d) => '০১২৩৪৫৬৭৮৯'[d]);

  /* ------------------------------------------------------------------
     2. Lung / bronchial-tree drawing (seeded, so it is identical on
        every load). Used in the hero card, services background and
        video thumbnails.
     ------------------------------------------------------------------ */
  const SVGNS = 'http://www.w3.org/2000/svg';
  const LOBE_L = 'M88 34C66 24 38 46 28 80C18 114 20 150 40 163C58 174 84 166 89 148C93 128 93 80 88 34Z';
  const LOBE_R = 'M112 34C134 24 162 46 172 80C182 114 180 150 160 163C142 174 116 166 111 148C107 128 107 80 112 34Z';

  function seeded(seed) {
    return () => ((seed = (seed * 16807) % 2147483647) / 2147483647);
  }

  function grow(x, y, a, len, depth, max, out, tips, rnd) {
    // a = 0 points straight down; positive a bends toward +x.
    const x2 = x + Math.sin(a) * len;
    const y2 = y + Math.cos(a) * len;
    const bend = (rnd() - 0.5) * len * 0.3;
    const cx = (x + x2) / 2 + Math.cos(a) * bend;
    const cy = (y + y2) / 2 - Math.sin(a) * bend;
    out.push({ d: `M${x.toFixed(1)} ${y.toFixed(1)}Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`, depth });
    if (depth >= max) { tips.push([x2, y2, depth]); return; }
    const spread = 0.34 + rnd() * 0.2;
    const k = 0.7 + rnd() * 0.08;
    grow(x2, y2, a - spread, len * k, depth + 1, max, out, tips, rnd);
    grow(x2, y2, a + spread * (0.9 + rnd() * 0.25), len * k, depth + 1, max, out, tips, rnd);
  }

  function buildLungs(svg, variant) {
    const rnd = seeded(variant === 'big' ? 1234 : 4242);
    const maxDepth = variant === 'mini' ? 3 : variant === 'big' ? 5 : 4;
    const branches = [];
    const tips = [];
    // Left lung: lower + upper lobe airways. Right lung mirrors it.
    grow(84, 86, -0.5, 24, 1, maxDepth, branches, tips, rnd);
    grow(84, 84, -2.25, 15, 2, maxDepth, branches, tips, rnd);
    grow(116, 86, 0.5, 24, 1, maxDepth, branches, tips, rnd);
    grow(116, 84, 2.25, 15, 2, maxDepth, branches, tips, rnd);

    const uid = Math.random().toString(36).slice(2, 8);
    const widthFor = (d) => Math.max(0.7, 2.4 - d * 0.38);

    let html = `<defs><clipPath id="lc-${uid}"><path d="${LOBE_L}"/><path d="${LOBE_R}"/></clipPath></defs>`;
    html += '<g class="breathe">';
    html += `<path class="lobe draw" pathLength="1" style="--dl:.1s" d="${LOBE_L}"/>`;
    html += `<path class="lobe draw" pathLength="1" style="--dl:.25s" d="${LOBE_R}"/>`;
    html += `<g clip-path="url(#lc-${uid})">`;
    branches.forEach((b) => {
      html += `<path class="airway draw" pathLength="1" stroke-width="${widthFor(b.depth).toFixed(2)}" style="--dl:${(0.7 + b.depth * 0.22).toFixed(2)}s" d="${b.d}"/>`;
    });
    tips.forEach(([x, y, d]) => {
      html += `<circle class="tip" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${variant === 'big' ? 1.3 : 1.9}" style="--dl:${(1.5 + d * 0.15).toFixed(2)}s"/>`;
    });
    html += '</g>';
    html += '<path class="trachea draw" pathLength="1" style="--dl:0s" d="M100 4V64"/>';
    html += '<path class="trachea draw" pathLength="1" style="--dl:.45s" d="M100 64C97 74 91 80 84 86"/>';
    html += '<path class="trachea draw" pathLength="1" style="--dl:.45s" d="M100 64C103 74 109 80 116 86"/>';
    html += '</g>';
    svg.classList.add('lungs');
    svg.innerHTML = html;
  }

  $$('svg[data-lungs]').forEach((svg) => buildLungs(svg, svg.dataset.lungs || 'card'));

  /* ------------------------------------------------------------------
     3. Hero title: split into words for a masked rise-in.
     ------------------------------------------------------------------ */
  const UNDERLINE = '<svg class="underline" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M3 8C42 3 92 2 140 5S188 9 197 4"/></svg>';

  function splitWords(el) {
    let i = 0;
    const frag = document.createDocumentFragment();
    Array.from(el.childNodes).forEach((node) => {
      if (node.nodeType === Node.TEXT_NODE) {
        node.textContent.split(/(\s+)/).forEach((part) => {
          if (!part) return;
          if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
          const w = document.createElement('span'); w.className = 'w';
          const wi = document.createElement('span'); wi.className = 'wi'; wi.style.setProperty('--i', i++);
          wi.textContent = part; w.appendChild(wi); frag.appendChild(w);
        });
      } else {
        const w = document.createElement('span'); w.className = 'w';
        const wi = document.createElement('span'); wi.className = 'wi'; wi.style.setProperty('--i', i++);
        if (node.tagName === 'EM') node.insertAdjacentHTML('beforeend', UNDERLINE);
        wi.appendChild(node); w.appendChild(wi); frag.appendChild(w);
      }
    });
    el.textContent = '';
    el.appendChild(frag);
    el.setAttribute('aria-label', el.textContent.trim());
  }

  /* ------------------------------------------------------------------
     4. Language switch (EN ⇄ বাংলা)
     ------------------------------------------------------------------ */
  const i18nEls = $$('[data-i18n]');
  i18nEls.forEach((el) => { el.dataset.en = el.innerHTML; });
  $$('[data-i18n-ph]').forEach((el) => { el.dataset.enPh = el.getAttribute('placeholder') || ''; });
  const langBtn = $('[data-lang-toggle]');

  function applyLang(next, animate) {
    lang = next;
    document.documentElement.lang = next;
    i18nEls.forEach((el) => {
      const key = el.dataset.i18n;
      el.innerHTML = next === 'bn' && BN[key] != null ? BN[key] : el.dataset.en;
    });
    $$('[data-i18n-ph]').forEach((el) => {
      el.setAttribute('placeholder', next === 'bn' ? (BN[el.dataset.i18nPh] || el.dataset.enPh) : el.dataset.enPh);
    });
    langBtn.textContent = UI[next].langBtn;
    langBtn.setAttribute('aria-label', UI[next].langLabel);

    const title = $('.hero-title');
    const name = $('[data-split]');
    splitWords(name);
    if (animate && !reduceMotion) {
      title.classList.remove('is-in');
      void title.offsetWidth; // restart the word animation
      title.classList.add('is-in');
    }
    renderCounters(true);
    updateStatus();
    $$('[data-err]').forEach((e) => { e.textContent = ''; });
    $$('.field.has-error').forEach((f) => f.classList.remove('has-error'));
  }

  langBtn.addEventListener('click', () => {
    const next = lang === 'en' ? 'bn' : 'en';
    store.set('lang', next);
    applyLang(next, true);
  });

  /* ------------------------------------------------------------------
     5. Live chamber status (Asia/Dhaka) + today in the weekly grid
     ------------------------------------------------------------------ */
  function dhakaNow() {
    const parts = new Intl.DateTimeFormat('en-US', {
      timeZone: 'Asia/Dhaka', weekday: 'short', hour: 'numeric', hourCycle: 'h23', year: 'numeric', month: '2-digit', day: '2-digit',
    }).formatToParts(new Date());
    const get = (t) => (parts.find((p) => p.type === t) || {}).value;
    const day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'));
    return { day, hour: Number(get('hour')), iso: `${get('year')}-${get('month')}-${get('day')}` };
  }

  function updateStatus() {
    const { day, hour } = dhakaNow();
    const t = UI[lang];
    const isOpenDay = day !== 5;
    let text; let open = false;
    if (isOpenDay && hour >= 16 && hour < 21) { text = t.open; open = true; }
    else if (isOpenDay && hour < 16) text = t.laterToday;
    else if (day === 5) text = t.saturday;
    else if (day === 4) text = t.satAfterThu;
    else text = t.tomorrow;
    $$('[data-status]').forEach((s) => {
      s.classList.toggle('is-open', open);
      s.querySelector('.status-text').textContent = text;
    });
    $$('[data-week] li').forEach((li) => li.classList.toggle('is-today', Number(li.dataset.day) === day));
  }

  /* ------------------------------------------------------------------
     6. Counters
     ------------------------------------------------------------------ */
  const counters = $$('[data-count]');
  function renderCounters(final) {
    counters.forEach((c) => {
      const n = final || c.dataset.done ? c.dataset.count : c.textContent;
      c.textContent = lang === 'bn' ? toBnDigits(n) : n;
    });
  }
  function runCounter(el) {
    const target = Number(el.dataset.count);
    if (reduceMotion) { el.dataset.done = '1'; renderCounters(true); return; }
    const start = performance.now();
    const dur = 1400;
    const tick = (now) => {
      const p = Math.min(1, (now - start) / dur);
      const v = Math.round(target * (1 - Math.pow(1 - p, 3)));
      el.textContent = lang === 'bn' ? toBnDigits(v) : v;
      if (p < 1) requestAnimationFrame(tick); else el.dataset.done = '1';
    };
    el.textContent = lang === 'bn' ? '০' : '0';
    requestAnimationFrame(tick);
  }

  /* ------------------------------------------------------------------
     7. Scroll reveals
     ------------------------------------------------------------------ */
  $$('[data-stagger]').forEach((g) => Array.from(g.children).forEach((c, i) => c.style.setProperty('--i', i)));

  function settle(el) {
    // Drop the reveal hooks once the entrance is over so hover
    // transitions are not slowed by stagger delays.
    const kids = el.hasAttribute('data-stagger') ? el.children.length : 1;
    const delay = parseFloat(getComputedStyle(el).getPropertyValue('--d')) || 0;
    setTimeout(() => {
      el.removeAttribute('data-reveal');
      el.removeAttribute('data-stagger');
    }, reduceMotion ? 0 : delay * 1000 + kids * 80 + 1100);
  }

  function reveal(el) {
    el.classList.add('is-in');
    if (el.matches('[data-lungs]')) el.classList.add('is-drawn');
    $$('svg[data-lungs]', el).forEach((s) => s.classList.add('is-drawn'));
    $$('[data-count]', el).forEach(runCounter);
    if (el.matches('[data-reveal], [data-stagger]') && !el.classList.contains('hero-title')) settle(el);
  }

  const watched = $$('[data-reveal], [data-stagger], [data-hero-visual], .big-tree, .map-card, .thumb-art');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    watched.forEach(reveal);
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        reveal(e.target);
        io.unobserve(e.target);
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
    watched.forEach((el) => io.observe(el));
  }

  /* ------------------------------------------------------------------
     8. Scroll-linked: header, progress bar, timeline fill
     ------------------------------------------------------------------ */
  const header = $('[data-header]');
  const progress = $('.scroll-progress');
  const timeline = $('[data-timeline]');
  const tItems = timeline ? $$('li', timeline) : [];
  let ticking = false;

  function onScroll() {
    const y = window.scrollY;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    header.classList.toggle('is-scrolled', y > 8);
    progress.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0);

    if (timeline) {
      const r = timeline.getBoundingClientRect();
      const focus = window.innerHeight * 0.6;
      const p = Math.min(1, Math.max(0, (focus - r.top) / r.height));
      timeline.style.setProperty('--p', p.toFixed(4));
      tItems.forEach((li) => {
        li.classList.toggle('is-active', li.getBoundingClientRect().top + 30 < focus);
      });
    }
    ticking = false;
  }
  window.addEventListener('scroll', () => {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });

  /* ------------------------------------------------------------------
     9. Pointer effects (desktop only): magnetic buttons, card spotlight
     ------------------------------------------------------------------ */
  if (finePointer && !reduceMotion) {
    $$('.magnetic').forEach((btn) => {
      btn.addEventListener('pointermove', (e) => {
        const r = btn.getBoundingClientRect();
        const dx = (e.clientX - (r.left + r.width / 2)) / r.width;
        const dy = (e.clientY - (r.top + r.height / 2)) / r.height;
        btn.style.transform = `translate(${(dx * 8).toFixed(1)}px, ${(dy * 8).toFixed(1)}px)`;
      });
      btn.addEventListener('pointerleave', () => { btn.style.transform = ''; });
    });
    $$('.svc-card').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${e.clientX - r.left}px`);
        card.style.setProperty('--my', `${e.clientY - r.top}px`);
      });
    });
  }
  // Icons redraw on hover via pathLength-normalised strokes.
  $$('.svc-icon :is(path, circle)').forEach((p) => p.setAttribute('pathLength', '1'));

  /* ------------------------------------------------------------------
     10. Mobile menu
     ------------------------------------------------------------------ */
  const menuBtn = $('[data-menu-toggle]');
  const menu = $('#mobile-menu');
  function setMenu(open) {
    menuBtn.setAttribute('aria-expanded', String(open));
    menu.hidden = !open;
  }
  menuBtn.addEventListener('click', () => setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'));
  $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));

  /* ------------------------------------------------------------------
     11. Reviews marquee: duplicate cards for a seamless loop
     ------------------------------------------------------------------ */
  const track = $('.marquee-track');
  if (track && !reduceMotion) {
    Array.from(track.children).forEach((c) => {
      const clone = c.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      $$('[data-i18n]', clone).forEach((el) => { i18nEls.push(el); el.dataset.en = el.innerHTML; });
      track.appendChild(clone);
    });
  }

  /* ------------------------------------------------------------------
     12. Video facades (the real build swaps in the iframe on click)
     ------------------------------------------------------------------ */
  $$('[data-video]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.querySelector('.video-note')) return;
      const note = document.createElement('span');
      note.className = 'video-note';
      note.textContent = UI[lang].videoNote;
      btn.appendChild(note);
    });
  });

  /* ------------------------------------------------------------------
     13. Appointment form (front-end only in the prototype)
     ------------------------------------------------------------------ */
  const form = $('[data-form]');
  const success = $('[data-success]');
  const dateInput = $('#f-date');
  dateInput.min = dhakaNow().iso;

  function setErr(name, msg) {
    const slot = $(`[data-err="${name}"]`);
    slot.textContent = msg || '';
    slot.closest('.field').classList.toggle('has-error', Boolean(msg));
    return !msg;
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const t = UI[lang];
    const data = new FormData(form);
    // Normalise Bangla digits and +880 / 880 prefixes before validating.
    const phone = String(data.get('phone') || '')
      .replace(/[০-৯]/g, (d) => '০১২৩৪৫৬৭৮৯'.indexOf(d))
      .replace(/[\s-]/g, '')
      .replace(/^(\+?88)/, '');
    const date = String(data.get('date') || '');

    let ok = setErr('name', String(data.get('name') || '').trim().length < 2 ? t.errName : '');
    ok = setErr('phone', /^01[3-9]\d{8}$/.test(phone) ? '' : t.errPhone) && ok;

    let dateMsg = '';
    if (!date) dateMsg = t.errDate;
    else if (date < dateInput.min) dateMsg = t.errPast;
    else if (new Date(`${date}T12:00:00`).getDay() === 5) dateMsg = t.errFriday;
    ok = setErr('date', dateMsg) && ok;

    if (!ok) { const bad = $('.field.has-error input', form); if (bad) bad.focus(); return; }

    form.hidden = true;
    success.hidden = false;
    success.focus();
  });

  $('[data-reset]').addEventListener('click', () => {
    form.reset();
    success.hidden = true;
    form.hidden = false;
    $('#f-name').focus();
  });

  /* ------------------------------------------------------------------
     Boot
     ------------------------------------------------------------------ */
  $$('[data-year]').forEach((y) => { y.textContent = new Date().getFullYear(); });
  const saved = store.get('lang');
  applyLang(saved === 'bn' ? 'bn' : 'en', false);
  onScroll();
  setInterval(updateStatus, 60 * 1000);
})();
