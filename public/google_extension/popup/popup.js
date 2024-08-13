
        // Add event listener for Yahoo product registration
        document.getElementById("yahoo_product").addEventListener("click", () => {
            chrome.tabs.query({ active: true, currentWindow: true }, (tabs) => {
                chrome.scripting.executeScript({
                    target: { tabId: tabs[0].id },
                    function: yahoo_product_information_register
                });
            });
        });

        // Add event listener for Rakuten product registration
        document.getElementById("rakuten_product").addEventListener("click", () => {
            chrome.tabs.query({ active: true, currentWindow: true }, (tabs) => {
                chrome.scripting.executeScript({
                    target: { tabId: tabs[0].id },
                    function: rakuten_product_information_register
                });
            });
        });

        // Function to handle Yahoo product registration
        function yahoo_product_information_register() {
            const email = "topstar991122@gmail.com";

            // Attempt to retrieve Yahoo product details
            const janElement = document.getElementById("itm_cat");
            const priceElement = document.getElementsByClassName("elPriceNumber")[0];
            const urlElement = document.querySelector('meta[property="og:url"]');

            // Check if all necessary elements exist before proceeding
            if (janElement && priceElement && urlElement) {
                const jan = janElement.innerHTML.match(/\d{13}/)?.[0];
                const yahoo_price = priceElement.innerHTML.replace(/,/g, "");
                const yahoo_shop_url = urlElement.content;

                // Inject the form into the target element
                const inject = 
                    `<form target="_blank" method="get" action="https://yahookari.com/direct-price-update">
                        <div class="form-group">
                            <label for="titles">🥰YAHOORAKU🥰${email}</label>
                            <div style="margin-top: 10px;">
                                <label for="target_price">目標価格</label>
                                <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important;" />
                                円になったら通知する
                            </div>
                            <input type="hidden" name="shop_type" value="yahoo" />
                            <input type="hidden" name="email" value="${email}" />
                            <input type="hidden" name="jan" value="${jan}" />
                            <input type="hidden" name="register_price" value="${yahoo_price}" />
                            <input type="hidden" name="yahoo_shop_url" value="${yahoo_shop_url}" />
                            <div style="margin-top: 10px;">
                                <button type="submit" style="background:#3630a3;color:white;">トラッキング登録</button>
                            </div>
                        </div>
                    </form>`;

                const target = document.getElementById("prcdsp");
                if (target) {
                    target.innerHTML += inject;
                } else {
                    console.error("Target element for injection not found.");
                }
            } else {
                console.error("Required elements for Yahoo product registration not found.");
            }
        }

        // Function to handle Rakuten product registration
        function rakuten_product_information_register() {
            const email = "topstar991122@gmail.com";

            // Attempt to retrieve Rakuten product details
            const productDetailElement = document.getElementsByClassName("product-details--1NZnP")[0];
            const productDescriptionElement = document.getElementsByClassName("product-description--3QgVB")[0];

            if (productDetailElement && productDescriptionElement) {
                const jan = productDescriptionElement.getElementsByClassName("text-display--1Iony")[4]?.innerHTML.match(/\d{13}/)?.[0];
                let rakuten_price = productDetailElement.getElementsByClassName("value--3Z7Nj")[0]?.innerHTML;

                const newProductListElement = document.querySelectorAll("div[style='border:1px solid #ebebeb;border-radius:4px']")[0];
                const cheapProductElement = newProductListElement?.getElementsByClassName("spacer--xFAdr full-width--2JiOP")[0];
                const productButtonListElement = cheapProductElement?.getElementsByClassName("button-section--VJoXW")[0];
                const rakuten_shop_url = productButtonListElement?.getElementsByClassName("button--3SNaj size-xs--2qQUS")[0]?.href;

                if (jan && rakuten_price && rakuten_shop_url) {
                    rakuten_price = rakuten_price.replace(/,/g, "");

                    // Inject the form into the product detail element
                    const inject = 
                        `<form target="_blank" method="get" action="https://yahookari.com/direct-price-update">
                            <div class="form-group">
                                <label for="titles">🥰YAHOORAKU🥰${email}</label>
                                <div style="margin-top: 10px;">
                                    <label for="target_price">目標価格</label>
                                    <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important;" />
                                    円になったら通知する
                                </div>
                                <input type="hidden" name="shop_type" value="rakuten" />
                                <input type="hidden" name="email" value="${email}" />
                                <input type="hidden" name="jan" value="${jan}" />
                                <input type="hidden" name="register_price" value="${rakuten_price}" />
                                <input type="hidden" name="rakuten_shop_url" value="${rakuten_shop_url}" />
                                <div style="margin-top: 10px;">
                                    <button type="submit" style="background:#3630a3;color:white;">トラッキング登録</button>
                                </div>
                            </div>
                        </form>`;

                    productDetailElement.innerHTML += inject;
                } else {
                    console.error("Required elements for Rakuten product registration not found.");
                }
            } else {
                console.error("Required elements for Rakuten product details not found.");
            }
        }
    