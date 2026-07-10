### This Plugin Is Modify to Extend Some Functionality
	* Change the Plugin name
	* Disable Update
	* On wp-admin post 'create doi'/'recreate doi' fileds
	* are auto populate based on previous data
	* it has now support add more authors
	* doi setting page is changed
	* all the setting and changes are reflect exisitng code
	* on the front-end now it is showing doi data
	* Show install plugin name list in wp-admin using a page 'Installed Plugins'
	* Add * on Required Fileds on Create Doi Form
	* For Live Doi Submission Every time it create issue for xml format
	* you can check a xml format here if it has no error or has error

### Remember

* Each Series ISSN Need to be uniqueue ... DOI will Assign the Title to the ISSN 
* So It need to Be uniqueue
* We can save it and Validate it


### Test a Online From For DOI Submission for  Journal/Conference/Book Here
   * (https://apps.crossref.org/webDeposit/) [https://apps.crossref.org/webDeposit/]

### XML parser for doi data test: 

[https://www.crossref.org/02publishers/parser.html] (https://www.crossref.org/02publishers/parser.html)
	
### Error Finding Community it really Helps

[https://community.crossref.org/t/struggling-with-pending-doi-submission/3561/2](https://community.crossref.org/t/struggling-with-pending-doi-submission/3561/2)

### Example of Success Mail

```xml
<?xml version="1.0" encoding="UTF-8"?>
<doi_batch_diagnostic status="completed" sp="ds3.crossref.org">
   <submission_id>1624414840</submission_id>
   <batch_id>Arafatlivetest.x</batch_id>
   <record_diagnostic status="Success">
      <doi>10.58233/Qz1PSqIo</doi>
      <msg>Successfully updated</msg>
   </record_diagnostic>
   <record_diagnostic status="Success">
      <doi>10.58233/VfRiEOuG</doi>
      <msg>Successfully updated</msg>
      <citations_diagnostic>
         <citation key="ref1" status="resolved_reference">10.34104/ajpab.023.01480162</citation>
      </citations_diagnostic>
   </record_diagnostic>
   <batch_data>
      <record_count>2</record_count>
      <success_count>2</success_count>
      <warning_count>0</warning_count>
      <failure_count>0</failure_count>
   </batch_data>
</doi_batch_diagnostic>

```

### Login to live url:: [ https://doi.crossref.org/servlet/deposit ]( https://doi.crossref.org/servlet/deposit ) or Test Url:: [ https://test.crossref.org/servlet/deposit ]( https://test.crossref.org/servlet/deposit )

** Then Go to Submission --> Administration --> Now paste the submission id that you get in the mail
	* CrossRef submission ID: 1624414840
[ https://doi.crossref.org/servlet/submissionAdmin ] ( https://doi.crossref.org/servlet/submissionAdmin )


** if you want to submit a XML Using admin from then go to Submission -> upload "select * metadata"

[ https://doi.crossref.org/servlet/submissionAdmin?sf=showUpload ] ( https://doi.crossref.org/servlet/submissionAdmin?sf=showUpload )

### Check Screenshot Folder for Screenshots

### All client Required Change are added

### Live Generated Doi are
   * https://www.doi.org/10.58233/ivescsvw
   * https://doi.org/10.58233/Qz1PSqIo --> submission id --> 1624414840
   * https://www.doi.org/10.58233/vbVhRqJo --> submission id --> 1625209536
   * https://www.doi.org/10.58233/0ZsK7k8Q --> submission id --> 1625207566
   * https://www.doi.org/10.58233/BmqHJBz6 --> submission id --> 1625310578
   * https://www.doi.org/10.58233/zKkX3jeG --> submission id --> 1625310512
   * https://www.doi.org/10.58233/0JOUQorz --> submission id --> 1625310140
   * https://www.doi.org/10.58233/utXw33Ra --> submission id --> 1625311916
   * https://www.doi.org/10.58233/9lJLCDTM --> submission id --> 1625312962
   * https://www.doi.org/10.58233/9lJLCDTM --> submission id --> 1625313016
   * https://www.doi.org/10.58233/8z4wFptn --> submission id --> 1625313648
   * https://www.doi.org/10.58233/w4ttF1U6 --> submission id --> 1625315761


### Version 501
   * Fully Creating Live Doi Now .
   * It is Fully Done Now 
   * For First Time Submit Doi On Live Keep the track of Last Submit Timestamp
   * It is uploading the wp.simplerscript.com test server at that time Timestamp Was
   * update_option('wl_doi_timestamp', '20240420075239002');
   * When you Change Server Just take the Last TimeStamp from that server 
   * Using this $wl_timestamp = get_option('wl_doi_timestamp');
   * Now Update this code update_option('wl_doi_timestamp', '20240420075239002');
   * Now Install the Plugin and Enjoy

### Version 502
   * Make Doi Part of the Conference Persistence Once it Created


### Version 503
   * Now it is Working for Single Conference and We are passing only one DOI
   * In previous we was passing 2 doi now we are passing one doi
   * The Code is now Organize and Made this Module Based

### Version 504
   * Add Details Log File with 
      * title
      * api mode
      * generated doi
      * date time
      * log

   * On Xml File Generated or Doi Auto Submit
      * now It is Showing Alert


### Version 505
   * Return post guid
   * Previously it was a static url 
   * now it is the Post url