

      chrome.action.onClicked.addListener((tab) => {
        chrome.scripting.executeScript({
          target: {tabId: tab.id},
          function: openYahooRakuExtension
        });
      });

      function openYahooRakuExtension() {
          yahoo_product_information_register();
          rakuten_product_information_register();

          // Function to handle Yahoo product registration
          function yahoo_product_information_register() {
              const email = "yahooraku@admin.com";


              // Attempt to retrieve Yahoo product details
              const janElement = document.getElementById("itm_cat");
              const priceElement = document.querySelector(`.styles_price__7WGwS[itemprop="price"]`);
              const urlElement = document.querySelector(`meta[property="og:url"]`);

              if (janElement && priceElement && urlElement) {
                  let priceText = priceElement.textContent;
                  let price = priceText.replace(/[^\d]/g, ""); 
                  let yahoo_price = parseInt(price, 10);

                  const jan = janElement.innerHTML.match(/\d{13}/)?.[0];

                  const yahoo_shop_url = urlElement.content;

                  // Inject the form into the target element
                  const inject = 
                      `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px" action="https://yahooraku.xyz/direct-price-update">
                          <div class="form-group">
                              <label for="titles">${email}</label>
                              <div style="margin-top: 10px;">
                                  <label for="target_price">目標価格</label>
                                  <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important; border:1px solid black;" />
                                  円になったら通知する
                              </div>
                              <input type="hidden" name="shop_type" value="yahoo" />
                              <input type="hidden" name="email" value="${email}" />
                              <input type="hidden" name="jan" value="${jan}" />
                              <input type="hidden" name="register_price" value="${yahoo_price}" />
                              <input type="hidden" name="yahoo_shop_url" value="${yahoo_shop_url}" />
                              <div style="margin-top: 10px;">
                                  <button type="submit" style="background:#3630a3;color:white; padding:5px; border-radius: 4px">トラッキング登録</button>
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
              const email = "yahooraku@admin.com";

              // Attempt to retrieve Rakuten product details
              const productDetailElement = document.getElementsByClassName("product-details--1NZnP")[0];
              const productDescriptionElement = document.getElementsByClassName("product-description--3QgVB")[0];

              if (productDetailElement && productDescriptionElement) {
                  const jan = productDescriptionElement.getElementsByClassName("text-display--1Iony")[4]?.innerHTML.match(/\d{13}/)?.[0];
                  let rakuten_price = productDetailElement.getElementsByClassName("value--3Z7Nj")[0]?.innerHTML;
                  const rakuten_shop_url = window.location.href;

                  console.log(jan, rakuten_price, rakuten_shop_url)

                  if (jan && rakuten_price && rakuten_shop_url) {
                      rakuten_price = rakuten_price.replace(/,/g, "");

                      // Inject the form into the product detail element
                      const inject = 
                          `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px" action="https://yahooraku.xyz/direct-price-update">
                              <div class="form-group">
                                  <label for="titles">${email}</label>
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
                    const rakuten_shop_url = window.location.href;
                    const priceCalculationConfig = document.getElementById("priceCalculationConfig");
                    let rakuten_price = priceCalculationConfig.getAttribute("data-price");
                    const jan = document.getElementsByClassName("normal_reserve_item_number")[0].innerHTML;

                    const elementToInject = document.getElementsByClassName("normal-reserve-icon-39-shop")[0];

                    if (jan && rakuten_price && rakuten_shop_url && elementToInject) {
                        rakuten_price = rakuten_price.replace(/,/g, "");

                        // Inject the form into the product detail element
                        const inject = 
                            `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px"  action="https://yahooraku.xyz/direct-price-update">
                                <div class="form-group">
                                    <label for="titles">${email}</label>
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
                            elementToInject.innerHTML += inject;
                    } else {
                        console.error("Required elements for Rakuten product registration not found.");
                    }
              }
          }
        
      }
    