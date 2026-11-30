<footer>
  {{-- <div class="btn-up-block">
    <a href="#top">
      <svg width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path fill-rule="evenodd" clip-rule="evenodd" d="M31 2.58331C15.3063 2.58331 2.58337 15.3062 2.58337 31C2.58337 46.6937 15.3063 59.4166 31 59.4166C46.6938 59.4166 59.4167 46.6937 59.4167 31C59.4167 15.3062 46.6938 2.58331 31 2.58331ZM22.4931 36.7014C22.0059 37.172 21.3533 37.4324 20.676 37.4265C19.9987 37.4206 19.3507 37.1489 18.8718 36.6699C18.3928 36.191 18.1211 35.543 18.1152 34.8657C18.1093 34.1883 18.3697 33.5358 18.8403 33.0486L29.1736 22.7152C29.6581 22.2309 30.315 21.9589 31 21.9589C31.685 21.9589 32.342 22.2309 32.8265 22.7152L43.1598 33.0486C43.6304 33.5358 43.8908 34.1883 43.8849 34.8657C43.879 35.543 43.6073 36.191 43.1283 36.6699C42.6493 37.1489 42.0014 37.4206 41.3241 37.4265C40.6467 37.4324 39.9942 37.172 39.507 36.7014L31 28.1945L22.4931 36.7014Z" fill="#8a8a8b"/>
      </svg>
    </a>
  </div> --}}
  <div class="footer-block">
    <div class="footer-left">
      <div class="footer-left-block">
        {{-- <div class="title-block">
              <p class="send-title">Send message:</p>
        </div> --}}
        <div class="title-block">
          <div class="copyrights" id="copyrights" style="color: {{ $footerElements['copyrights_owner']->color }}">&copy;&nbsp; 
            @if (isset($footerElements['copyrights_owner']) &&  $footerElements['copyrights_owner']->is_visible)
            {!! $footerElements['copyrights_owner']->trans('title') !!}.&nbsp;
            @endif
            {{___('All rights reserved')}}. 
            @if (isset($footerElements['copyrights_years']) &&  $footerElements['copyrights_years']->is_visible)
            {{ $footerElements['copyrights_years']->title }}
            @endif
          </div>
        </div>            
      </div>
    </div>
    <div class="footer-center">
      <div class="footer-center-block">
        {{-- <textarea name="message-footer" id="messageFooter" class="message-footer" placeholder="write a message to the author here ..."></textarea>
        <button type="button" class="btn-send-footer">Send</button>             --}}
      </div>
    </div>
    <div class="footer-right">
      <div class="footer-right-block">
        <div class="socials-block">
          <a href="#" class="social-icon">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M24 10.5C24 10.1022 24.158 9.72064 24.4393 9.43934C24.7206 9.15804 25.1022 9 25.5 9C25.8978 9 26.2794 9.15804 26.5607 9.43934C26.842 9.72064 27 10.1022 27 10.5C27 10.8978 26.842 11.2794 26.5607 11.5607C26.2794 11.842 25.8978 12 25.5 12C25.1022 12 24.7206 11.842 24.4393 11.5607C24.158 11.2794 24 10.8978 24 10.5Z" fill="#453B3A"/>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M18 10.875C16.1103 10.875 14.2981 11.6257 12.9619 12.9619C11.6257 14.2981 10.875 16.1103 10.875 18C10.875 19.8897 11.6257 21.7019 12.9619 23.0381C14.2981 24.3743 16.1103 25.125 18 25.125C19.8897 25.125 21.7019 24.3743 23.0381 23.0381C24.3743 21.7019 25.125 19.8897 25.125 18C25.125 16.1103 24.3743 14.2981 23.0381 12.9619C21.7019 11.6257 19.8897 10.875 18 10.875ZM13.125 18C13.125 16.7071 13.6386 15.4671 14.5529 14.5529C15.4671 13.6386 16.7071 13.125 18 13.125C19.2929 13.125 20.5329 13.6386 21.4471 14.5529C22.3614 15.4671 22.875 16.7071 22.875 18C22.875 19.2929 22.3614 20.5329 21.4471 21.4471C20.5329 22.3614 19.2929 22.875 18 22.875C16.7071 22.875 15.4671 22.3614 14.5529 21.4471C13.6386 20.5329 13.125 19.2929 13.125 18Z" fill="#453B3A"/>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M25.887 4.2495C20.6451 3.66814 15.355 3.66814 10.113 4.2495C7.09502 4.587 4.65752 6.9645 4.30352 9.9975C3.68268 15.3144 3.68268 20.6856 4.30352 26.0025C4.65752 29.0355 7.09352 31.413 10.113 31.7505C15.355 32.3306 20.645 32.3306 25.887 31.7505C28.905 31.413 31.3425 29.0355 31.6965 26.0025C32.3174 20.6856 32.3174 15.3144 31.6965 9.9975C31.3425 6.9645 28.9065 4.587 25.887 4.2495ZM10.362 6.4845C15.4385 5.92156 20.5616 5.92156 25.638 6.4845C27.633 6.7095 29.2305 8.283 29.463 10.26C30.0647 15.4025 30.0647 20.5975 29.463 25.74C29.3428 26.7076 28.8998 27.6063 28.2058 28.2911C27.5117 28.9759 26.6071 29.4067 25.638 29.514C20.5616 30.0769 15.4385 30.0769 10.362 29.514C9.39293 29.4067 8.4883 28.9759 7.79425 28.2911C7.10021 27.6063 6.65728 26.7076 6.53702 25.74C5.93531 20.5975 5.93531 15.4025 6.53702 10.26C6.65728 9.29244 7.10021 8.39367 7.79425 7.70888C8.4883 7.02409 9.39293 6.59176 10.362 6.4845Z" fill="#453B3A"/>
            </svg>
          </a>
        </div>
        <div class="signature-block">
          @if (isset($footerElements['signature_img']) && $footerElements['signature_img']->is_visible)
            <img src="{{ asset('storage/elements/'.$footerElements['signature_img']->image_path) }}" alt="signature" class="signature" id="signatureImg">        
          @endif
          {{-- <img src="../../assets/images/signature.png" alt="signature" class="signature" id="signatureImg"> --}}
        </div>
      </div>
    </div>
  </div>
</footer>