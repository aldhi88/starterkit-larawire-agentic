// Run with: node tests/Browser/notification-audio.cjs
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

(async () => {
    const listeners = {}, players = [];
    const sounds = {
        chime: { url: '/assets/starter/audio/kaca-ganda.wav' },
        bell: { url: '/assets/starter/audio/sinyal.wav' },
        gentle: { url: '/assets/starter/audio/bambu.wav' },
    };
    const config = { dataset: { sound: 'bell', customUrl: '', sounds: JSON.stringify(sounds) } };
    const document = { addEventListener: (name, callback) => { (listeners[name] ||= []).push(callback); }, querySelector: () => config };
    class Audio {
        constructor(url) { this.url = url; players.push(this); }
        play() { return new Promise((resolve, reject) => { this.resolve = resolve; this.reject = reject; }); }
        pause() { this.paused = true; }
        removeAttribute(name) { assert.equal(name, 'src'); }
        load() { this.reject(new Error('Stopped')); }
    }
    const window = { addEventListener() {}, Audio, navigator: { userActivation: { hasBeenActive: true } } };
    vm.runInNewContext(fs.readFileSync(path.resolve(__dirname, '../../public/assets/starter/js/starter-runtime.js'), 'utf8'), { window, document, setTimeout, clearTimeout });
    const runtime = window.StarterTemplate;
    runtime.bind(); runtime.bind();
    assert.equal(players.length, 0);
    const expectPlay = async (sound, url) => {
        const result = runtime.playNotificationSound(sound);
        const audio = players.at(-1);
        assert.equal(audio.url, url);
        audio.resolve();
        assert.equal(await result, true);
    };
    await expectPlay(null, sounds.bell.url);
    const pending = runtime.playNotificationSound('gentle');
    assert.equal(players[0].paused, true);
    assert.equal(players.at(-1).url, sounds.gentle.url);
    await expectPlay('chime', sounds.chime.url);
    assert.equal(await pending, false);
    assert.equal(runtime.notificationAudioElement, players.at(-1));

    const updated = listeners['starter-notification-sound-updated'];
    assert.equal(updated.length, 1);
    updated[0]({ detail: { sound: 'chime' } });
    updated[0]({ detail: { sound: 'https://external.test/audio' } });
    assert.equal(config.dataset.sound, 'chime');
    assert.equal(players.length, 3);
    await expectPlay('unknown', sounds.chime.url);
    runtime.stopNotificationSound();
    assert.equal(runtime.notificationAudioElement, null);
    window.Audio = null;
    assert.equal(await runtime.playNotificationSound(), false);
    window.Audio = Audio;
    window.navigator.userActivation.hasBeenActive = false;
    assert.equal(await runtime.playNotificationSound(), false);
    window.navigator.userActivation.hasBeenActive = true;
    assert.equal(players.length, 4);

    const customUrl = '/settings/notifications/audio';
    updated[0]({ detail: { sound: 'custom', customUrl } });
    assert.equal(config.dataset.sound, 'custom');
    await expectPlay(null, customUrl);
    for (const invalid of ['https://external.test/a.mp3', '//external.test/a', '/\\external.test/a']) {
        updated[0]({ detail: { sound: 'custom', customUrl: invalid } });
        assert.equal(config.dataset.customUrl, customUrl);
    }
    const blocked = runtime.playNotificationSound();
    players.at(-1).reject(new Error('Playback denied'));
    assert.equal(await blocked, false);
    assert.equal(runtime.notificationAudioElement, null);
    const form = runtime.notificationPreferences('gentle');
    let deferred;
    form.$wire = { $set: (...args) => { deferred = args; } };
    form.useDefault();
    assert.equal(form.sound, 'chime');
    assert.deepEqual(deferred, ['sound', 'chime', false]);
    console.log('Local effects, custom audio, overlapping previews, blocked playback and deferred defaults passed.');
})().catch((error) => { console.error(error); process.exitCode = 1; });
