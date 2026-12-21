import { defineStore } from 'pinia';
import { initialState } from './initial_state';
import { getters }      from './getters';
import { actions }      from './actions';

export const useHomePageStore = defineStore('single_product_page', {
    state: () => ({ ...initialState }),
    getters: { ...getters },
    actions: { ...actions },
});
