   <div class="col-3">

       <div class="">
           <div class="d-flex justify-content-between">
               <div class="anton-regular fs-4 py-2" style="opacity: 0.7">Featured Article</div>
           </div>

           <div class="">
               @for ($i = 0; $i < 2; $i++)
                   <figure class="figure">
                       <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}"
                           class="figure-img img-fluid rounded" alt="...">
                       <a class="redaction-35-bold text-dark hover-link" href="{{ route('web.article') }}"
                           style="font-size: 15px; display: inline-block; width: 95%">
                           {{ $title }}
                       </a>
                       <div class="d-flex justify-content-between pt-2 pfs-3">

                           <p class="archivo-black-regular">
                               Nov {{ rand(01, 30) }}, {{ rand(2020, 2026) }}
                           </p>
                           <div class="d-flex justify-content-between" style="padding-right: 10px">
                               <p class="">Written By:&nbsp;</p>
                               <p class="fw-bolder text-decoration-underline">
                                   Ipsum Dolor
                               </p>
                           </div>
                       </div>
                   </figure>
               @endfor
           </div>
           <div class="d-flex justify-content-center">
               <a class="fjalla-one-regular " style="font-size: 15px" href="{{ route('web.featured') }} ">
                   See more featured articles.</a>
           </div>
       </div>

       <hr>

       <div class="">
           <div class="d-flex justify-content-between">
               <div class="anton-regular fs-4 fw-light py-2" style="opacity: 0.7">Trending Article</div>
           </div>

           <div class="">
               @for ($j = 0; $j < 3; $j++)
                   <figure class="figure">
                       <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}"
                           class="figure-img img-fluid rounded" alt="...">
                       <a class="redaction-35-bold text-dark hover-link" href="{{ route('web.article') }}"
                           style="font-size: 15px; display: inline-block; width: 95%">
                           {{ $title }}
                       </a>
                       <div class="d-flex justify-content-between pt-2 pfs-3">

                           <p class="archivo-black-regular">
                               Nov {{ rand(01, 30) }}, {{ rand(2020, 2026) }}
                           </p>
                           <div class="d-flex justify-content-between" style="padding-right: 10px">
                               <p class="">Written By:&nbsp;</p>
                               <p class="fw-bolder text-decoration-underline">
                                   Ipsum Dolor
                               </p>
                           </div>
                       </div>
                   </figure>
               @endfor
           </div>
           <div class="d-flex justify-content-center">
               <a class="fjalla-one-regular " style="font-size: 15px" href="{{ route('web.trending') }}">
                   See more trending articles.</a>
           </div>
       </div>
   </div>
