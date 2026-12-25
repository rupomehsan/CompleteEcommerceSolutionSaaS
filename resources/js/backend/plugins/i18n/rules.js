// Sentences that carry numbers or names, and the many generated form labels ("Enter Customer Name",
// "Select Payment Status"). These are built from a small glossary instead of one phrase each.

const GLOSSARY = `
name=নাম;full=পূর্ণ;first=প্রথম;last=শেষ;email=ইমেইল;e-mail=ইমেইল;phone=ফোন;mobile=মোবাইল;number=নম্বর;no=নম্বর;address=ঠিকানা;password=পাসওয়ার্ড;username=ইউজারনেম;
title=টাইটেল;subtitle=সাব-টাইটেল;heading=হেডিং;description=বিবরণ;details=বিস্তারিত;detail=বিস্তারিত;note=নোট;notes=নোট;comment=মন্তব্য;comments=মন্তব্য;message=বার্তা;text=লেখা;content=কনটেন্ট;
status=স্ট্যাটাস;type=ধরন;category=ক্যাটাগরি;categories=ক্যাটাগরি;subcategory=সাব-ক্যাটাগরি;subcategories=সাব-ক্যাটাগরি;childcategory=চাইল্ড ক্যাটাগরি;childcategories=চাইল্ড ক্যাটাগরি;brand=ব্র্যান্ড;
product=পণ্য;products=পণ্য;order=অর্ডার;orders=অর্ডার;customer=কাস্টমার;customers=কাস্টমার;user=ইউজার;users=ইউজার;role=রোল;roles=রোল;supplier=সাপ্লায়ার;employee=কর্মী;buyer=ক্রেতা;referrer=রেফারার;writer=লেখক;sender=প্রেরক;
price=দাম;amount=পরিমাণ;amt=পরিমাণ;total=মোট;subtotal=সাবটোটাল;discount=ছাড়;tax=ট্যাক্স;charge=চার্জ;delivery=ডেলিভারি;shipping=শিপিং;payment=পেমেন্ট;paid=পরিশোধিত;due=বাকি;balance=ব্যালেন্স;commission=কমিশন;percentage=শতাংশ;level=লেভেল;
quantity=পরিমাণ;qty=পরিমাণ;stock=স্টক;weight=ওজন;size=সাইজ;color=রং;colour=রং;sku=SKU;code=কোড;reference=রেফারেন্স;ref=রেফারেন্স;voucher=ভাউচার;ledger=লেজার;account=অ্যাকাউন্ট;group=গ্রুপ;
date=তারিখ;time=সময়;day=দিন;days=দিন;month=মাস;year=বছর;start=শুরু;started=শুরু;end=শেষ;ended=শেষ;from=থেকে;to=পর্যন্ত;valid=বৈধ;until=পর্যন্ত;publish=প্রকাশ;published=প্রকাশিত;scheduled=নির্ধারিত;created=তৈরি;updated=আপডেট;
image=ছবি;images=ছবি;photo=ছবি;picture=ছবি;thumbnail=থাম্বনেইল;gallery=গ্যালারি;logo=লোগো;banner=ব্যানার;icon=আইকন;avatar=অবতার;file=ফাইল;attachment=সংযুক্তি;video=ভিডিও;link=লিংক;url=URL;website=ওয়েবসাইট;
display=প্রদর্শন;sort=ক্রম;serial=ক্রম;position=অবস্থান;active=সক্রিয়;featured=ফিচার্ড;available=উপলব্ধ;verified=যাচাইকৃত;allow=অনুমতি;show=দেখান;top=টপ;
button=বাটন;btn=বাটন;bg=ব্যাকগ্রাউন্ড;background=ব্যাকগ্রাউন্ড;font=ফন্ট;section=সেকশন;page=পেজ;meta=মেটা;keyword=কিওয়ার্ড;keywords=কিওয়ার্ড;seo=SEO;alt=Alt;
country=দেশ;division=বিভাগ;district=জেলা;upazila=স্টেশন;station=স্টেশন;thana=স্টেশন;union=ইউনিয়ন;village=গ্রাম;city=শহর;state=রাজ্য;post=পোস্ট;area=এলাকা;location=অবস্থান;lat=অক্ষাংশ;lon=দ্রাঘিমাংশ;map=ম্যাপ;
warehouse=গুদাম;room=রুম;carton=কার্টন;purchase=ক্রয়;quotation=কোটেশন;return=রিটার্ন;refund=রিফান্ড;exchange=এক্সচেঞ্জ;old=পুরাতন;new=নতুন;reason=কারণ;method=পদ্ধতি;request=অনুরোধ;
facebook=ফেসবুক;twitter=টুইটার;linkedin=লিংকডইন;youtube=ইউটিউব;instagram=ইনস্টাগ্রাম;whatsapp=WhatsApp;gmail=জিমেইল;login=লগইন;app=অ্যাপ;secret=সিক্রেট;key=কী;token=টোকেন;api=API;endpoint=এন্ডপয়েন্ট;
host=হোস্ট;port=পোর্ট;encryption=এনক্রিপশন;mode=মোড;provider=প্রোভাইডার;server=সার্ভার;template=টেমপ্লেট;topic=টপিক;sending=পাঠানো;receivers=প্রাপক;individual=ব্যক্তিগত;contact=যোগাযোগ;history=ইতিহাস;
ticket=টিকেট;support=সাপোর্ট;taken=গ্রহণকারী;priority=অগ্রাধিকার;subject=বিষয়;company=কোম্পানি;industry=শিল্প;opening=খোলার সময়;rating=রেটিং;review=রিভিউ;response=উত্তর;helpful=সহায়ক;unhelpful=অসহায়ক;
transaction=লেনদেন;trans=লেনদেন;wallet=ওয়ালেট;withdrawal=উত্তোলন;minimum=সর্বনিম্ন;maximum=সর্বোচ্চ;min=সর্বনিম্ন;max=সর্বোচ্চ;usage=ব্যবহার;current=বর্তমান;applicable=প্রযোজ্য;per=প্রতি;
used=ব্যবহৃত;by=দ্বারা;at=সময়;of=এর;and=ও;or=বা;for=জন্য;the=;a=;in=;on=;with=;
cod=ক্যাশ অন ডেলিভারি;ip=IP;id=ID;ids=ID;bn=বাংলা;bit=বিট;ram=RAM;rom=ROM;lifetime=আজীবন;loyalty=লয়্যালটি;points=পয়েন্ট;spent=খরচ;verified=যাচাইকৃত;
select=বাছুন;enter=লিখুন;upload=আপলোড করুন;choose=বাছুন;
admin=অ্যাডমিন;answer=উত্তর;billing=বিলিং;bottom=নিচের;combo=কম্বো;condition=অবস্থা;credential=ক্রেডেনশিয়াল;dashboard=ড্যাশবোর্ড;deposit=জমা;destroy=মুছে ফেলা;digital=ডিজিটাল;editor=এডিটর;form=ফর্ম;guide=গাইড;header=হেডার;highlight=হাইলাইট;how=কিভাবে;get=পাওয়া;glance=এক নজরে;aglance=এক নজরে;item=আইটেম;list=তালিকা;manage=ম্যানেজ;permission=পারমিশন;personal=ব্যক্তিগত;project=প্রজেক্ট;stat=পরিসংখ্যান;strip=স্ট্রিপ;trust=ট্রাস্ট;todo=করণীয়;update=আপডেট;us=আমাদের;use=ব্যবহার;viewer=দর্শক;why=কেন;it=;crm=CRM;inventory=ইনভেন্টরি;wrong=ভুল;changed=বদলানো;mind=মত;described=বর্ণিত;progress=চলমান;hold=হোল্ড;adjustment=সমন্বয়;solved=সমাধান;approved=অনুমোদিত;requested=অনুরোধ করা;received=গ্রহণ করা;rejected=প্রত্যাখ্যাত;damaged=ক্ষতিগ্রস্ত;fixed=নির্দিষ্ট;sandbox=স্যান্ডবক্স;live=লাইভ;completed=সম্পন্ন;delivered=ডেলিভারড;pending=অপেক্ষমান;confirmed=কনফার্মড;processing=প্রসেসিং;cancelled=বাতিল;failed=ব্যর্থ;success=সফল;draft=ড্রাফট;open=খোলা;closed=বন্ধ;yes=হ্যাঁ;no=না;other=অন্যান্য;item=আইটেম;not=নয়;as=;is=;
billing=বিলিং;expense=খরচ;income=আয়;cash=ক্যাশ;hand=হাতে;shop=শপ;rent=ভাড়া;equity=ইকুইটি;liability=দায়;asset=সম্পদ;inside=ভেতরে;outside=বাইরে;dhaka=ঢাকা;bangladesh=বাংলাদেশ;external=বাইরের;fields=ফিল্ড;field=ফিল্ড;columns=কলাম;column=কলাম;must=;match=মেলাতে হবে;
passive=নিষ্ক্রিয়;income=আয়;recaptcha=reCAPTCHA;subsidiary=সহায়ক;subscribed=সাবস্ক্রাইবড;works=কাজ;about=সম্পর্কে;benefit=সুবিধা;blog=ব্লগ;card=কার্ড;config=কনফিগ;configuration=কনফিগারেশন;configure=কনফিগার;custom=কাস্টম;device=ডিভাইস;expense=খরচ;expenses=খরচ;faq=প্রশ্নোত্তর;flag=ফ্ল্যাগ;gateway=গেটওয়ে;google=গুগল;hero=হিরো;model=মডেল;money=টাকা;next=পরবর্তী;notification=নোটিফিকেশন;outlet=আউটলেট;policy=নীতি;promo=প্রোমো;promotional=প্রচারমূলক;push=পুশ;question=প্রশ্ন;rate=হার;setting=সেটিং;settings=সেটিংস;setup=সেটআপ;side=পাশ;sim=সিম;sms=SMS;social=সোশ্যাল;source=সোর্স;step=ধাপ;storage=স্টোরেজ;tag=ট্যাগ;terms=শর্তাবলী;testimonial=টেস্টিমোনিয়াল;transfer=ট্রান্সফার;unit=ইউনিট;warranty=ওয়ারেন্টি;mlm=MLM;attribute=অ্যাট্রিবিউট;attributes=অ্যাট্রিবিউট;step=ধাপ;
`
  .split(/[;\n]/)
  .map((p) => p.trim().split("="))
  .filter((p) => p.length === 2)
  .reduce((m, [k, v]) => m.set(k, v), new Map());

const DAYS = { Mon: "সোমবার", Tue: "মঙ্গলবার", Wed: "বুধবার", Thu: "বৃহস্পতিবার", Fri: "শুক্রবার", Sat: "শনিবার", Sun: "রবিবার" };
const MONTHS = { Jan: "জানুয়ারি", Feb: "ফেব্রুয়ারি", Mar: "মার্চ", Apr: "এপ্রিল", May: "মে", Jun: "জুন", Jul: "জুলাই", Aug: "আগস্ট", Sep: "সেপ্টেম্বর", Oct: "অক্টোবর", Nov: "নভেম্বর", Dec: "ডিসেম্বর" };

function word(w) {
  const k = w.toLowerCase().replace(/[_]/g, " ");
  return GLOSSARY.get(k) ?? GLOSSARY.get(k.replace(/s$/, "")) ?? GLOSSARY.get(k.replace(/ies$/, "y")) ?? GLOSSARY.get(k.replace(/es$/, "")) ?? null;
}

/** "Customer Name" -> "কাস্টমার নাম"; null when most words are unknown. */
function phrase(text, toBn) {
  if (toBn.has(text)) return toBn.get(text);
  const words = text.split(/[\s_]+/).filter(Boolean);
  if (!words.length) return null;
  let known = 0;
  const out = words.map((w) => {
    const t = word(w);
    if (t !== null) known++;
    return t === null ? w : t;
  });
  return known * 2 >= words.length && known > 0 ? out.filter((w) => w !== "").join(" ") : null;
}

export function translateRule(text, toBn) {
  let m;

  // "Enter Customer Name", "Select Payment Status", "Upload Banner Image"
  if ((m = text.match(/^(Enter|Select|Upload|Choose) (.+)$/))) {
    const rest = phrase(m[2], toBn);
    if (rest) return `${rest} ${{ Enter: "লিখুন", Select: "বাছুন", Upload: "আপলোড করুন", Choose: "বাছুন" }[m[1]]}`;
    return null;
  }

  // "Active (3)", "Trash (12)"
  if ((m = text.match(/^(.+?)\s*\((\d+)\)$/)) && toBn.has(m[1])) return `${toBn.get(m[1])} (${m[2]})`;

  // "Search users…"
  if ((m = text.match(/^Search (.+?)(…|\.\.\.)?$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `${rest} খুঁজুন${m[2] ? "…" : ""}`;
  }

  // "Selected: 3", "3 selected"
  if ((m = text.match(/^Selected:?\s*(\d+)$/))) return `বাছাই করা: ${m[1]}`;
  if ((m = text.match(/^(\d+) selected$/))) return `${m[1]}টি বাছাই করা`;

  // "Add Row", "Create Product", "Edit User", "View Order", "All Products", "New Product", "Save Changes", "Delete Product"
  if ((m = text.match(/^(Add|Create|New|Edit|View|Delete|Remove|Save|All|Manage|Import|Export) (.+)$/))) {
    const rest = phrase(m[2], toBn);
    if (rest) {
      const verb = { Add: "যোগ করুন", Create: "তৈরি করুন", Edit: "এডিট করুন", View: "দেখুন", Delete: "মুছুন", Remove: "সরান", Save: "সংরক্ষণ করুন", Manage: "ম্যানেজ করুন", Import: "ইমপোর্ট", Export: "এক্সপোর্ট" }[m[1]];
      if (m[1] === "All") return `সব ${rest}`;
      if (m[1] === "New") return `নতুন ${rest}`;
      return `${rest} ${verb}`;
    }
  }

  // "Failed to load X" / "Failed to save X"
  if ((m = text.match(/^Failed to (load|save|delete) (.+?):?$/))) {
    const rest = phrase(m[2], toBn);
    if (rest) return `${rest} ${{ load: "লোড", save: "সংরক্ষণ", delete: "মুছে ফেলা" }[m[1]]} করা যায়নি`;
  }

  // "Browse, search and manage product categories."
  if ((m = text.match(/^Browse, search and manage (.+?)\.?$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `${rest} ব্রাউজ, খুঁজুন ও ম্যানেজ করুন।`;
  }
  if ((m = text.match(/^Fill in the details to create a new (.+?)\.?$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `নতুন ${rest} তৈরি করতে তথ্য দিন।`;
  }
  if ((m = text.match(/^Select all (.+?) on this page$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `এই পেজের সব ${rest} বাছুন`;
  }
  if ((m = text.match(/^Columns must match the (.+?) fields\.?$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `কলামগুলো ${rest} ফিল্ডের সাথে মিলতে হবে।`;
  }
  if ((m = text.match(/^View Details of (.+)$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `${rest} এর বিস্তারিত দেখুন`;
  }
  if ((m = text.match(/^Update the (.+?) and save your changes\.?$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `${rest} আপডেট করে পরিবর্তন সংরক্ষণ করুন।`;
  }
  // "Product Management", "Crm Management"
  if ((m = text.match(/^(.+?) Management$/))) {
    const rest = phrase(m[1], toBn);
    if (rest) return `${rest} ম্যানেজমেন্ট`;
  }

  // dashboard and lists: "+50 new", "4 days ago", "vs previous 30 days", greetings
  if ((m = text.match(/^\+(\d+) new$/))) return `+${m[1]} নতুন`;
  if ((m = text.match(/^vs previous (\d+) days$/))) return `আগের ${m[1]} দিনের তুলনায়`;
  if ((m = text.match(/^(\d+) (second|minute|hour|day|week|month|year)s? ago$/))) {
    return `${m[1]} ${{ second: "সেকেন্ড", minute: "মিনিট", hour: "ঘণ্টা", day: "দিন", week: "সপ্তাহ", month: "মাস", year: "বছর" }[m[2]]} আগে`;
  }
  if ((m = text.match(/^Good (morning|afternoon|evening|night),\s*(.*)$/))) {
    return `${{ morning: "শুভ সকাল", afternoon: "শুভ অপরাহ্ন", evening: "শুভ সন্ধ্যা", night: "শুভ রাত্রি" }[m[1]]}, ${m[2]}`;
  }
  // dates: "Dec 21, 2026", "Friday, December 25, 2026 at 3:59 PM"
  if (/\b(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]* \d{1,2}\b/.test(text) && /^[A-Za-z]{3,9},? [A-Za-z]{3,9}\.? \d{1,2}|^[A-Za-z]{3,9} \d{1,2},? ?\d{0,4}/.test(text)) {
    const out = text
      .replace(/\b(Mon|Tues?|Wed(?:nes)?|Thu(?:rs)?|Fri|Sat(?:ur)?|Sun)(day)?\b/g, (x, d) => DAYS[d.slice(0, 3)] ?? x)
      .replace(/\b(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?/g, (x, mo) => MONTHS[mo])
      .replace(/ at /, " ")
      .replace(/\bAM\b/, "এএম")
      .replace(/\bPM\b/, "পিএম");
    if (out !== text) return out;
  }

  // a bare label made of known words: "Delivery Charge", "Order Status", "Is Active"
  const bare = text.replace(/^Is /, "");
  if (/^[A-Za-z _/&-]+$/.test(text) && text.split(/\s+/).length <= 4) {
    const rest = phrase(bare, toBn);
    if (rest && rest !== bare) return text.startsWith("Is ") ? `${rest} কি?` : rest;
  }

  return null;
}
