<div x-data="cookieConsent" @keydown.escape.window="close()">
    <div class="cookie" x-show="show" x-cloak role="dialog" aria-labelledby="cookie-title" aria-describedby="cookie-text">
        <p class="cookie__title" id="cookie-title">We value your privacy</p>
        <p class="cookie__text" id="cookie-text">We use cookies to enhance your browsing experience, serve personalised ads or content, and analyse our traffic. By clicking "Accept All", you consent to our use of cookies.</p>
        <div class="cookie__prefs" x-show="customise" x-collapse>
            <label><input type="checkbox" checked disabled> Necessary (always on)</label>
            <label><input type="checkbox" x-model="analytics"> Analytics</label>
            <label><input type="checkbox" x-model="marketing"> Advertising</label>
        </div>
        <div class="cookie__btns">
            <button type="button" x-show="!customise" @click="customise = true">Customise</button>
            <button type="button" x-show="customise" @click="save()">Save</button>
            <button type="button" @click="reject()">Reject All</button>
            <button type="button" class="is-primary" @click="accept()">Accept All</button>
        </div>
    </div>
    <button type="button" class="cookie-revisit" x-show="!show" x-cloak @click="show = true; customise = true" aria-label="Cookie settings" :aria-expanded="show">
        <x-icon name="cookie" />
    </button>
</div>
