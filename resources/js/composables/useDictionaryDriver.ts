import { ref, watch } from 'vue';

export type DictionaryDriver = 'redis' | 'sqlite';

const STORAGE_KEY = 'dictionary_driver';

const saved = typeof window !== 'undefined' ? window.localStorage.getItem(STORAGE_KEY) : null;
const driver = ref<DictionaryDriver>(saved === 'sqlite' ? 'sqlite' : 'redis');

watch(driver, (val) => {
    if (typeof window !== 'undefined') {
        window.localStorage.setItem(STORAGE_KEY, val);
    }
});

export function useDictionaryDriver() {
    const setDriver = (value: DictionaryDriver) => {
        driver.value = value;
    };

    return {
        driver,
        setDriver,
    };
}