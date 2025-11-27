@extends('layouts.app')

@section('content')
  <div class="wrapper">
  <div class="row space-under-section">
      <div class="col-12 mt-3 mb-3">
        <h1>{{ __('about-us.title') }}</h1>
      </div>
      <div class="container-fluid mb-4">
        <p class='text-about'>
          {{ __('about-us.content') }}
        </p>
      </div>
      <div class="col-12">
        <div class="row">

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer1x240.png" alt="Viachaslau «Slava» Miadzvedzeu">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Viachaslau «Slava» Miadzvedzeu</p>
                <p>{{ __('about-us.position') }} &#8212; Lageransvarig</p>
                <p>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0709423271">070-942 32 71</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:slava@cotsverige.se">slava@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Сitius, Altius, Fortius!» Snabbare,
                  högre, starkare!»</p>
                <p>{{ __('about-us.values') }} &#8212; Lycka är att göra det man vill och vilja det man gör.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag kan prata fem språk och jag gör 12 000 chins per år.</p>
              </article>
          </div>

          <!-- <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer2x240.png" alt="Vova Romaniv">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Vova Romaniv</p>
                <p>{{ __('about-us.position') }} &#8212; Servicetekniker</p>
                <a>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0760604186">076-060 41 86</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:Vova.romaniv@cotsverige.se">Vova.romaniv@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Det enda sättet att göra någonting riktigt bra är att älska det du gör.»</p>
                <p>{{ __('about-us.values') }} &#8212; Jag har varit i Ukraina, Rumänien, Ungern, Slovakien, Polen, Litauen, Lettland & Estland och har på tre dagar kört över 3000 km med bil.</p>
              </article>
          </div> -->

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer3x240.png" alt="Sergej Martynenko">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Sergej Martynenko</p>
                <p>{{ __('about-us.position') }} &#8212; Lager & logistik</p>
                <p>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0704823075">070-482 30 75</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:sergej.martyneko@cotsverige.se">sergej.martyneko@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; « Allt i världen är relativt »</p>
                <p>{{ __('about-us.values') }} &#8212; Det viktigaste i livet är att arbeta. </p>
                <p>{{ __('about-us.note') }} &#8212; Fiske och svampplockning står mig varmt om hjärtat. </p>
              </article>
          </div>

          <!-- <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer4x240.png" alt="Viktar Sakalachka">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Viktar Sakalachka </p>
                <p>{{ __('about-us.position') }} &#8212; Lager & logistik </p>
                <a>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0762762460">076-276 24 60</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:viktar.sakalachka@cotsverige.se">viktar.sakalachka@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Life is like a box of chocolates. You never know what you’re gonna get.»</p>
                <p>{{ __('about-us.values') }} &#8212; Vincere non e importante: e la sola cosa che conti!</p>
                <p>{{ __('about-us.note') }} &#8212; Jag arbetade 3 år som en tysklärare på universitet i Belarus.</p>
              </article>
          </div> -->

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer12x240.png" alt="Isac Aiderfors">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Isac Aiderfors</p>
                <p>{{ __('about-us.position') }} &#8212; Lager & logistik</p>
                <p>{{ __('about-us.tel') }} &#8212;  <a class="button is-small p-0" href="tel:0769423198">070-942 31 98</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:fikre.haile@cotsverige.se">Isac.aiderfors@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Du måste våga förlora för att vinna»</p>
                <p>{{ __('about-us.values') }} &#8212; Familj och vänner kommer alltid först.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag har jobbat i Zimbabwe 3 månader med lejon och mött vilda elefanter ute i buschen. Jag har även hoppat bungyjump från 125 meter.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer6x240.png" alt="Fredrik Holmberg">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Fredrik Holmberg</p>
                <p>{{ __('about-us.position') }} &#8212; Logistikansvarig </p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0721647412" class="button is-small p-0">072-164 74 12</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:fredrik.holmberg@cotsverige.se">fredrik.holmberg@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Ett misstag är ett bevis på att du försöker» </p>
                <p>{{ __('about-us.values') }} &#8212; Man ska behandla andra som man själv vill bli behandlad.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag är extremt idrottsintresserad, framför allt av Formel 1</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer10x240.png" alt="Cecilia Hjertqvist">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Cecilia Hjertqvist</p>
                <p>{{ __('about-us.position') }} &#8212; Lager & Logistik</p>
{{--                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0700963781" class="button is-small p-0">070-096 37 81</a></p>--}}
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:cecilia.hjertqvist@cotsverige.se">cecilia.hjertqvist@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Success means doing the best we can with what we have.» </p>
                <p>{{ __('about-us.values') }} &#8212; Focus on making yourself better; not on thinking that you are better.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag spelar baseboll och trummor på fritiden.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer15x240.png" alt="Anders Mårder">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Anders Mårder</p>
                <p>{{ __('about-us.position') }} &#8212; Lager & logistik</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0731568263" class="button is-small p-0"> 073-156 82 63</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:anders.marder@cotsverige.se">anders.marder@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Hur kan du veta att det är omöjligt om du inte försöker?» </p>
                <p>{{ __('about-us.values') }} &#8212; There is no I in team.</p>
                <p>{{ __('about-us.note') }} &#8212;  Är gammal hårdrockstrummis och har sett Metallica live X antal gånger i 5 olika länder.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="customer-avatar text-center">
              <img src="/assets/images/Ramsus240x240.png" alt="Rasmus Lodfelt Eriksson">
            </div>
            <article class="customer-info">
              <p>{{ __('about-us.name') }} &#8212; Rasmus Lodfelt Eriksson</p>
              <p>{{ __('about-us.position') }} &#8212; Lager & logistik</p>
              <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0731568263" class="button is-small p-0">073-156 82 63</a></p>
              <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:rasmus.lodfelt@cotsverige.se">rasmus.lodfelt@cotsverige.se</a></p>
              <p>{{ __('about-us.quote') }} &#8212; «Misstag visar bara att vi vågar försöka»</p>
              <p>{{ __('about-us.values') }} &#8212; Vi är alltid starkare tillsammans.</p>
              <p>{{ __('about-us.note') }} &#8212; På fritiden bygger jag drönare.</p>
            </article>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="customer-avatar text-center">
              <img src="/assets/images/Sam240x240.png" alt="Sam Elfstrand">
            </div>
            <article class="customer-info">
              <p>{{ __('about-us.name') }} &#8212; Sam Elfstrand</p>
              <p>{{ __('about-us.position') }} &#8212; Lager & logistik</p>
              <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:sam.elfstrand@cotsverige.se">sam.elfstrand@cotsverige.se</a></p>
              <p>{{ __('about-us.quote') }} &#8212; «Jättekul! En sån här chans får man bara en gång i livet.»</p>
              <p>{{ __('about-us.values') }} &#8212; Man ska behandla andra som man själv vill bli behandlad.</p>
              <p>{{ __('about-us.note') }} &#8212; Jag sjunger i kör på fritiden och jag kan även spela fyra instrument.</p>
            </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer7x240.png" alt="André Inglander">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; André Inglander</p>
                <p>{{ __('about-us.position') }} &#8212; Account Manager</p>
                <p>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0703600813">070-360 08 13</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:andre.inglander@cotsverige.se">andre.inglander@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Förändring är det som skapar förbättring» — «Working hard for something we don’t care about is called stress; Working hard for something we love is called passion»</p>
                <p>{{ __('about-us.values') }} &#8212; Finns inget ont som inte har något gott med sig.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag glömde att sätta tillbaka pumphandtaget i pumpstationen på Circle K innan jag körde iväg i full fart. Slangen slets av och handtaget följde med bilen.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="customer-avatar text-center">
              <img src="/assets/images/customer11x240.png" alt="Göran Mikalsen">
            </div>
            <article class="customer-info">
              <p>{{ __('about-us.name') }} &#8212; Göran Mikalsen</p>
              <p>{{ __('about-us.position') }} &#8212; Account Manager</p>
              <p>{{ __('about-us.tel') }} &#8212; <a class="button is-small p-0" href="tel:0703600813">073-156 82 60</a></p>
              <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:goran.mikalsen@cotsverige.se">goran.mikalsen@cotsverige.se</a></p>
              <p>{{ __('about-us.quote') }} &#8212; «When nothing goes right go left»</p>
              <p>{{ __('about-us.values') }} &#8212; Har du lovat så har du lovat.</p>
              <p>{{ __('about-us.note') }} &#8212; Jag har besökt 70+ länder och jobbat i många av dem.</p>
            </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer8x240.png" alt="Dennis Jordell">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Dennis Jordell</p>
                <p>{{ __('about-us.position') }} &#8212; Produktchef / Account Manager</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0703600475" class="button is-small p-0">070-360 04 75</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:dennis.jordell@cotsverige.se">dennis.jordell@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Comfort is the enemy of progress.» — «Find your comfortzone, then leave it.»</p>
                <p>{{ __('about-us.values') }} &#8212; Ställ dig i andras skor även om de är för små.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag har åkt igenom USA med husbil.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer13х240.png" alt="Stefan Söderborg">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Stefan Söderborg</p>
                <p>{{ __('about-us.position') }} &#8212; Account Manager</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0731568261" class="button is-small p-0">073-156 82 61</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:stefan.soderborg@cotsverige.se">stefan.soderborg@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Finns det en vilja - finns det en väg»</p>
                <p>{{ __('about-us.values') }} &#8212; Alla uppgifter är värda att utföras så väl man bara kan.</p>
                <p>{{ __('about-us.note') }} &#8212; Sitter ogärna still. Vill att det ska hända saker. Gillar det mesta och provar gärna på nya saker. Ogillar att förlora.</p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer14x240.png" alt="David Sandin">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; David Sandin</p>
                <p>{{ __('about-us.position') }} &#8212; Account Manager</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0731568262" class="button is-small p-0">073-156 82 62</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:stefan.soderborg@cotsverige.se">david.sandin@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Life isn't about waiting for the storm to pass. It's about learning to dance in the rain»</p>
                <p>{{ __('about-us.values') }} &#8212;  En positiv tanke om morgonen kan förändra resten av din dag!</p>
                <p>{{ __('about-us.note') }} &#8212; Jag blev stoppad av en polis i Danmark med en stege i händerna. </p>
              </article>
          </div>
          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/filip-240-240.png" alt="Filip Magnusson">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Filip Magnusson</p>
                <p>{{ __('about-us.position') }} &#8212; Account Manager</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0731568262" class="button is-small p-0">073-156 82 64</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:filip.magnusson@cotsverige.se">filip.magnusson@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «Everything should be made as simple as possible, but not simpler.»</p>
                <p>{{ __('about-us.values') }} &#8212;  Att hjälpa andra får dig själv att må bättre.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag är starkare än min far och bänkar 140kg. </p>
              </article>
          </div>

          <div class="col-md-6 col-lg-4">
              <div class="customer-avatar text-center">
                <img src="/assets/images/customer9x240.png" alt="Jonas Magnusson">
              </div>
              <article class="customer-info">
                <p>{{ __('about-us.name') }} &#8212; Jonas Magnusson</p>
                <p>{{ __('about-us.position') }} &#8212; VD</p>
                <p>{{ __('about-us.tel') }} &#8212; <a href="tel:0703600417" class="button is-small p-0">070-360 04 17</a></p>
                <p>{{ __('about-us.mail') }} &#8212; <a class="button is-small p-0" href="mailto:jonas.magnusson@cotsverige.se">jonas.magnusson@cotsverige.se</a></p>
                <p>{{ __('about-us.quote') }} &#8212; «The way we see problem, is the problem» — «Alla gränser är osynliga förutom för den som har målat upp dem»</p>
                <p>{{ __('about-us.values') }} &#8212; Behandla dina anställda som du vill att dina anställda behandlar dina kunder. <br> - Vi ramlar för att lära oss att ställa oss upp igen.</p>
                <p>{{ __('about-us.note') }} &#8212; Jag sprang ett maraton på Stockholm Stadion och åkte Vasaloppet på en stakmaskin under en och samma helg.</p>
              </article>
          </div>

        </div>

      </div>
    </div>
  </div>
@endsection
