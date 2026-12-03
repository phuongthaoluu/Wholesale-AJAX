# Wholesale-AJAX — Integration Test Record

## 1. Test Scope and Environment

| Item | Description |
| --- | --- |
| Course | Web Programming & Applications (503073) |
| Topic | Topic 2 — AJAX |
| Application | BellaSally Wholesale Product Management System |
| Test date | 3 December 2026 |
| Test type | Manual integration testing |
| Test environment | Windows, XAMPP (Apache, PHP, MySQL), Google Chrome |
| Application URL | `http://localhost/demo/GK/Wholesale-AJAX/` |
| Target branch | `main` |
| Target commit | `dc814fd` |
| Functional test dataset | 10 products and 5 categories |

The integration tests covered product search, category filtering, inventory updates, Long Polling, performance measurement, navigation, and session-based access control. 

### 1.1. Testing Responsibilities

| Tester | Assigned test cases | Scope |
| --- | --- | --- |
| Luu Phuong Thao | IT-01–IT-06, IT-12–IT-15 | Product search, category filtering, live integration, access control, and overall system functionality |
| Huynh Ngoc Thanh | IT-07–IT-11 | Long Polling behavior, measurement functions, average calculation, history persistence, and CSV export |

## 2. Test Cases and Results

The following results are based on manual testing and team confirmation. PASS indicates that the actual result matched the expected result, while FAIL indicates a mismatch. The screenshots in Section 4 provide representative evidence of the tested functionality.

| ID | Test case | Test procedure | Expected result | Actual result | Status |
| --- | --- | --- | --- | --- | --- |
| IT-01 | Full-Page Reload Search | Product search using Full Reload and inspection of the corresponding Network request. | Matching products are displayed through a full-page document request. | The keyword `nuoc` returned four products with All selected. A separate Benchmark search for `mi` produced a document request with HTTP 200. | PASS |
| IT-02 | AJAX Fetch Search | Product search using AJAX Fetch and inspection of the search API request. | Matching products are displayed without a full-page reload. | The keyword `pepsi` returned one matching product in the beverage category. A separate Benchmark capture showed a single search API request. | PASS |
| IT-03 | Search Result Equivalence | Comparison of Full Reload and AJAX Fetch results using the same keyword and unchanged data, including product IDs, names, prices, stock quantities, ratings, and sold labels. | Both methods return equivalent results and display values. | Equivalent results and display values were confirmed for both methods. The available screenshots illustrate successful searches with different keywords. | PASS |
| IT-04 | Category Filter Integration | AJAX search for Pepsi followed by filtering with a matching category, an unrelated category, and All. | The matching category retains the product, the unrelated category returns zero results, and All restores the search results without reloading the page. | Pepsi appeared in the beverage category and disappeared in the household category. Selecting All restored the matching results. Category filtering was also demonstrated using Full Reload. | PASS |
| IT-05 | Empty and Unmatched Search | Searches for `ZZZ_NOT_FOUND_123` using both methods, followed by a search with an empty keyword and All selected. | Unmatched searches return zero products, while an empty search restores the available catalog. | Both methods returned zero products for the nonexistent keyword. An empty search restored the product catalog. | PASS |
| IT-06 | Inventory-to-Benchmark Live Update | Stock modification in Inventory while Long Polling was active on Benchmark, followed by stock restoration and polling cancellation. | Benchmark receives the updated stock quantity without a manual reload, and Inventory remains operational during polling. | The stock quantity of Pepsi (ID 2) changed from 100 to 135 in Inventory and was reflected automatically on Benchmark. Stock restoration and polling cancellation were confirmed. | PASS |
| IT-07 | Polling Timeout and Cancellation | Observation of Long Polling without inventory changes, followed by polling cancellation. | A completed timeout leaves the table unchanged. Cancellation prevents subsequent polls and restores the search controls. | The table remained unchanged after timeout. Polling cancellation prevented subsequent requests and restored the search controls. | PASS |
| IT-08 | Auto Measurement | Separate Full Reload and AJAX Fetch operations in Auto Measurement mode, with inspection of the metric cards and experiment history. | Successful operations generate Auto records containing the method, keyword, scenario, transfer size, TTFB, and DOM update behavior. | Both methods generated automatic measurements and corresponding history records with the expected information. | PASS |
| IT-09 | Manual Measurement | Entry and storage of measurements obtained from Chrome DevTools in Manual Measurement mode. | Entered values are stored accurately as Manual records, independently of Auto records. | Manual measurements were saved correctly and remained distinguishable from automatic measurements. | PASS |
| IT-10 | Average Calculation | Comparison of calculated averages with the arithmetic mean of two measurements within the same manual group. | Run counts and averages are accurate, with Auto and Manual measurements grouped separately. | Run counts and arithmetic averages were correct. Auto and Manual measurement groups remained separate. | PASS |
| IT-11 | History Persistence and CSV Export | Examination of exported CSV records and comparison of measurement history before and after a page refresh. | CSV export contains the recorded measurements, and history persists within the same browser profile. | The CSV contained the recorded measurements, and the experiment history remained available after refreshing the page. | PASS |
| IT-12 | Unauthenticated Page Access | Access to Products, Inventory, and Benchmark from an unauthenticated Incognito session. | Protected pages redirect to Login using the correct application path. | All three protected pages redirected to Login at the correct nested application path. | PASS |
| IT-13 | API Authorization | Unauthenticated GET requests to the Search Products, Categories, Save Product, and Long Polling APIs. | Each endpoint rejects unauthenticated access with an unauthorized JSON response and HTTP 401. | All four endpoints returned `success: false` and `Unauthorized. Please login first.` HTTP 401 behavior was confirmed by the team. | PASS |
| IT-14 | Login and Logout | Authentication with invalid and valid demo credentials, followed by logout and subsequent access to Products. | Invalid credentials are rejected, valid credentials grant access, and logout revokes protected-page access. | Invalid credentials were rejected, valid Admin credentials granted access to Products, and logout prevented subsequent access without authentication. | PASS |
| IT-15 | Final Integrated Smoke Test | Navigation between Products, Inventory, and Benchmark on `main`, including sidebar operation, product search, stock updates, and Console inspection. | The main pages load successfully and integrated features operate without unexpected JavaScript errors. | All three pages rendered correctly. Navigation, sidebar operation, product search, and live stock updates worked as expected. No unexpected JavaScript errors were reported. | PASS |

## 3. Test Summary

| Metric | Result |
| --- | ---: |
| Total test cases | 15 |
| Executed test cases (team-confirmed) | 15 |
| Passed | 15 |
| Failed | 0 |
| Pending | 0 |
| Pass rate | 100% |
| Evidence screenshots | 26 |

All 15 integration test cases passed according to the team's confirmation. No functional failures were reported during the test session.

## 4. Screenshot Evidence

The 26 screenshots are organized by test case ID. They represent the observed application behavior during manual integration testing. Several test cases share evidence where the same workflow covers multiple functions.

| Test case | Screenshot | Observation |
| --- | --- | --- |
| IT-01 | [Full Reload Search](screenshots/IT-01_full_reload_nuoc.png) | Search for `nuoc` with All selected; four matching products. |
| IT-01 | [Full Reload Network](screenshots/IT-01_reload_network.png) | Document request for `mi`, HTTP 200, 10 requests, and 369 kB transferred. |
| IT-02 | [AJAX Search](screenshots/IT-02_ajax_pepsi.png) | One matching Pepsi product in the beverage category. |
| IT-03 | Shared evidence from IT-01 and IT-02 | Successful search operations using both methods. The same-keyword equivalence result was confirmed separately. |
| IT-04 | [Unmatched Category — AJAX](screenshots/IT-04_unmatched_category.png) | Pepsi search with the household category selected; zero results. |
| IT-04 | [Unmatched Category — Full Reload](screenshots/IT-04_reload_unmatched_category.png) | Search for `nuoc` with the confectionery category selected; zero results. |
| IT-05 | [No Results — Full Reload](screenshots/IT-05_reload_no_results.png) | Full Reload search for `ZZZ_NOT_FOUND_123`; zero results. |
| IT-05 | [No Results — AJAX](screenshots/IT-05_ajax_no_results.png) | AJAX search for the same nonexistent keyword; zero results. |
| IT-05 | [Additional Unmatched Search](screenshots/IT-05_ajax_other_no_results.png) | AJAX search for `21wqeferterw`; zero results. |
| IT-06 | [Benchmark Before Update](screenshots/IT-06_benchmark_before.png) | Active Long Polling with Pepsi stock at 100. |
| IT-06 | [Inventory Stock Update](screenshots/IT-06_inventory_update.png) | Updated stock quantity of 135 and the corresponding live activity event. |
| IT-06 | [Benchmark After Update](screenshots/IT-06_benchmark_after.png) | Updated Pepsi stock quantity of 135 displayed through Long Polling. |
| IT-07 | Shared evidence from IT-06 | Inventory activity illustrates timeout behavior; cancellation was confirmed by the team. |
| IT-08 | [Full Reload Timing](screenshots/IT-08_reload_timing.png) | Document request with a waiting time of 18.14 ms and a total duration of 37.16 ms. |
| IT-08 | [AJAX Timing](screenshots/IT-08_ajax_timing.png) | Search API request with a waiting time of 13.71 ms and 480 B transferred. |
| IT-09 | Team confirmation | Successful storage of manual measurement records. |
| IT-10 | Team confirmation | Correct arithmetic averages and separate measurement groups. |
| IT-11 | Team confirmation | Successful CSV export and history persistence after a page refresh. |
| IT-12 | [Login Redirection](screenshots/IT-12_login_redirect.png) | Three Login tabs in an Incognito window following protected-page access. |
| IT-13 | [Search API Authorization](screenshots/IT-13_search_unauthorized.png) | Unauthorized JSON response from the Search Products API. |
| IT-13 | [Categories API Authorization](screenshots/IT-13_categories_unauthorized.png) | Unauthorized JSON response from the Categories API. |
| IT-13 | [Save Product API Authorization](screenshots/IT-13_save_product_unauthorized.png) | Unauthorized JSON response from the Save Product API. |
| IT-13 | [Long Polling API Authorization](screenshots/IT-13_long_poll_unauthorized.png) | Unauthorized JSON response from the Long Polling API. |
| IT-14 | [Invalid Credentials](screenshots/IT-14_invalid_credentials.png) | Invalid username `Admin1` and the corresponding authentication error. |
| IT-14 | [Login Form](screenshots/IT-14_login_form.png) | Admin login form with a masked password. |
| IT-14 | [Successful Login](screenshots/IT-14_login_success.png) | Authenticated Products page displaying Admin. |
| IT-14 | [Logout Control](screenshots/IT-14_logout_control.png) | Logout option displayed in the expanded sidebar. |
| IT-14 | [After Logout](screenshots/IT-14_after_logout.png) | Login page following logout and protected-page access testing. |
| IT-15 | [Products Page](screenshots/IT-15_products.png) | Product catalog and expanded sidebar navigation. |
| IT-15 | [Inventory Page](screenshots/IT-15_inventory.png) | Inventory interface displaying 11 products, 5 categories, and a total stock quantity of 920. |
| IT-15 | [Benchmark Page](screenshots/IT-15_benchmark.png) | Benchmark interface displaying all three communication methods. |

## 5. Evidence Coverage and Measurement Notes

The screenshots provide representative rather than exhaustive evidence. Test results not directly visible in the images were recorded from the team's confirmation. In particular, IT-07–IT-11 were assigned to Huynh Ngoc Thanh; dedicated evidence for polling cancellation, automatic measurement history, manual measurement, average calculation, and CSV persistence is not included in this screenshot package. The authorization screenshots show JSON response bodies rather than HTTP status codes, and IT-13 covers GET requests rather than POST requests. The final smoke-test screenshots show the application pages rather than Console output.

The exploratory DevTools captures recorded the following observations:

| Observation | Recorded value |
| --- | ---: |
| Full Reload document transfer size | 29.9 kB |
| Full Reload total transfer size | 369 kB |
| Full Reload request count | 10 |
| Full Reload request duration (Network capture) | 23 ms |
| Full Reload waiting time (separate Timing capture) | 18.14 ms |
| Full Reload total duration (separate Timing capture) | 37.16 ms |
| AJAX transfer size | 480 B |
| AJAX request count | 1 |
| AJAX waiting time | 13.71 ms |
| Inventory update latency | 75 ms |
| Inventory DOM update time | 4.6 ms |


## 6. Conclusion

 The results support the expected operation of product search, category filtering, inventory synchronization through Long Polling, benchmark measurement functions, authentication, and application navigation. The screenshot evidence documents representative workflows, while the official performance experiments provide a separate basis for evaluating the communication methods.
