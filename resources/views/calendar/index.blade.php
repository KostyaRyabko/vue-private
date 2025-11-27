@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="d-flex justify-content-center">
      <div class="m-4">
        <img src="{{ asset('assets/images/logo.svg') }}" alt="">
      </div>
      @if(!empty($user))
        <div class="m-4" style="display: flex; flex-direction: column; justify-content: center;">
          <img src="{{ asset('assets/images/special_user_logo/' . $user->user_logo ?? '')  }}" alt="" width="96">
        </div>
      @endif
    </div>

    <p>Visste Du att hos COT kan Du hyra verktyg och köpa infästning/förbrukning samtidigt?</p>

    <p>  Visste Du att det i snitt sker ett inbrott om året per var 10e anställd. Hur budgeterar och hanterar Ni denna
      problematik?</p>

    <p>  Visste Du att COT levererar med egna bilar och egna chaufförer?</p>

    <p> Visste Du att COT skickar ut veckorapporter för att Ni inte ska hyra något i onödan?</p>

    <p>  Visste Du att COT levererar samma dag Ni beställer eller för den skull till och med kostnadsfritt dagen efter?
      Planering lönar sig.</p>

    <p>  Visste Du att COT har sin Portal översatt på så väl engelska, polska som ryska?</p>


    <p>  Köpa billigt eller hyra dyrt. Det behöver inte vara så krasst. Hyr billigt (läs: ekonomiskt) och nyttja COT för
      logistik, materialval, konsultation och låt oss som jobbar med distribution att flytta och rengöra era maskiner
      kostnadseffektivt. Världen går mot en delad ekonomi och det gör vi också. Hur tänker ni?</p>


    <p>{{$user->user_name ?? ''}} – Vi har noga valt er som @if($havePartner) personer @else person @endif till dessa vykort av en väldigt enkel anledning. Vi är imponerade av er som
      företag och hur ni bedriver er dagliga verksamhet. I vår värld finns det inga förutsättningslösa möten utan vi vill
      helt enkelt bjuda in till ett förutsättningsfyllt möte senare i Augusti. Vänligen välj en dag och tid som passar er bäst så återkommer vi med en kalenderinbjudan till ert kontor.
    </p>

    <span>Varma sommarhälsningar</span>
    <br>
    <span>Jonas Magnusson tillsammans med hela COT-familjen</span>
    <br>
    <span>070-360 04 17</span>
    <br>
    <span><a href="mailto:jonas.magnusson@cotsverige.se">Jonas.magnusson@cotsverige.se</a></span>
    <br>
    <span><a href="https://www.cotsverige.se">www.cotsverige.se</a></span>

    <form method="post" id="from-1" action="{{ route(locale() . '.save-meet') }}">
      @csrf
      <div class="">
        <br>
        <label for="shipping_time">{{ __('contact-us.choose-a-date') }}</label>
        <input id="shipping_time" class="form-input meet-calendar" name="meet_calendar" placeholder="__:__">
        @if(!empty($user))
          <input type="hidden" name="special_user_id" value="{{$user->id}}">
        @endif
      </div>
      <div class="mt-4 d-flex justify-content-center">
        <input class="button is-accent" type="submit" value="{{ __('contact-us.submit') }}">
      </div>
    </form>
  </div>
@endsection
