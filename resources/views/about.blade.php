@extends('layouts.app')
@section('title', env('SITE_NAME') . '｜このサイトについて')


@section('content')

<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
       {{env('SITE_NAME')}} とは？
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
      <div class="accordion-body">
       日常の“ちょっと刺激的な時間”を、もっと自由に、もっとスマートに。
AnotherVideos（アナザービデオズ） は、FANZAで配信されている
サンプル動画・ライブチャット・同人誌・アダルトグッズなど、
多彩な“大人のエンタメ”をひとつの画面で楽しめる
横画面 × 縦スクロール型メディアサイトです。
新作・人気・おすすめ作品をワンタップで切り替え、
気になるコンテンツはそのままFANZA公式ページでチェック可能。
AnotherVideosは、
「探す」時間を減らし、「出会う」楽しさを増やす。
あなたの日常に、新しい発見と刺激を。
AnotherVideosは、“もうひとつの動画体験”をお届けします。
    </div>
  </div>
</div>  
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        違法なサイトですか？
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
      いいえ。AnotherVideos（アナザービデオズ）は安全なサイトです。動画・ライブチャット・同人・アダルトグッズなどの
FANZA公式コンテンツを紹介しています。
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        このサイトの利用料は？
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
    AnotherVideos（アナザービデオズ）のご利用に料金は一切かかりません。 
    当サイトは、動画・ライブチャット・同人・アダルトグッズなどを紹介する、 完全無料の情報メディアサイトです。 
    ユーザーの皆さまは、気になる作品をタップするだけで FANZA公式サイトへ直接アクセスし、 そのページで安心して購入・登録・視聴を行うことができます。
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
        権利者の方へ
      </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        AnotherVideos（アナザービデオズ）では、作品に関わるすべての権利を大切にしています。
  当サイトで紹介している画像・動画・商品情報などは、FANZA（DMM）公式のアフィリエイトプログラムを通じて取得した公式データをもとに掲載しています。
  掲載しているすべてのコンテンツの著作権・商標権・肖像権などは、それぞれの権利者様に帰属いたします。もし掲載内容に問題がある場合は、X（旧Twitter）公式アカウントよりご連絡ください。
  内容を確認のうえ、迅速に対応させていただきます。
  AnotherVideosは、クリエイターの皆さまや公式コンテンツを応援し、安心して楽しめる大人のエンタメ情報サイトを目指しています。
      </div>
    </div>
  </div>
    <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
        運営者情報
      </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        AnotherVideos（アナザービデオズ）は、個人により運営されている情報サイトです。
  当サイトは、FANZA（DMM）公式のアフィリエイトプログラムを通じて、
  動画・ライブチャット・同人・アダルトグッズなどの公式コンテンツを紹介しています。
  サイト内で紹介している商品や作品の販売・配信は、
  すべてFANZA（DMM）公式サイトにて行われており、
  AnotherVideos自体が販売・配信を行うことはありません。
  当サイトは、安心して利用できるエンタメ情報サイトを目指し、
  権利者様やユーザーの皆さまに配慮した運営を心がけています。
  ご連絡は、X（旧Twitter）の公式アカウントからお願いいたします。
      </div>
    </div>
  </div>
</div>
@endsection