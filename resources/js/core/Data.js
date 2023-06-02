class Data {

    constructor(data) {

        // Url and the prefix
        // For fetching data
        this.url = data.url;
        this.prefix = data.prefix;
        this.other = data.other;
        this.report = data.report;
        this.chat = data.chat ? data.chat : false;
        this.filters = {};



        // Default sort

        this.sort = {
            field : 'id',
            direction : 'desc',
        };

        // Size
        this.filters.size = 10;

        // Search

        this.filters.search = "";

        // Loading state

        this.loading = false;




        // Start Default Pages number

        this.page  = 1;

        // Default Content

        this.content = {
            current_page: 1,
            data: [],
            total: 0,
            to : 0
        };

        this.statistics = null;


    }

    // Building the url for sending on the ajax requests

    build(chatOverride =  false)
    {
        // Start url

        let number = chatOverride ? 1 : this.page;
        let url = `${window.location.origin}${this.url}?page=${number}`;

        for (const property in this.filters)
        {
            if (this.filters[property] !== undefined)
            {
                url += `&${property}=${this.filters[property]}`;
            }

        }

        // Adding Sort , Search , Page number  to the url
        return url + `&sort=${this.sort.field},${this.sort.direction}`;
    }

    fetch()
    {
        return this.load(false);
    }

    append()
    {
        return this.load(true);
    }

    appendChat()
    {
        return this.load(true , false , true);
    }

    buildReportUrl()
    {
        // Start url
        let url = `${window.location.origin}${this.report}?page=${this.page}`;

        for (const property in this.filters)
        {
            if (this.filters[property] !== undefined)
            {
                url += `&${property}=${this.filters[property]}`;
            }

        }

        // Adding Sort , Search , Page number  to the url
        return url + `&sort=${this.sort.field},${this.sort.direction}`;
    }

    // Building the url for sending on the ajax requests

    // Send Ajax Requests to the server and the assign values
    load(append , chatOverride = true , isNewChat = false)
    {
        return new Promise((resolve , reject) => {

            // Open the loader
            this.openLoader();

            // Assign the page number based on request
            this.page = append ? this.page + 1 : 1;

            window.axios.get(this.build(isNewChat)).then((response) => {


                if (this.other)
                {
                    this.statistics = response.data.body[this.other];
                }

                // Append Content

                if (append)
                {
                    // Push items to content
                    if (this.chat && chatOverride)
                    {
                        response.data.body[this.prefix].data.forEach((value) => {
                            this.content.data.unshift(value);
                        });

                    } else {

                        if (isNewChat)
                        {
                            response.data.body[this.prefix].data.reverse().forEach((value) => {
                                this.content.data.push(value);
                            });

                        } else {

                            response.data.body[this.prefix].data.forEach((value) => {
                                this.content.data.push(value);
                            });

                        }
                    }

                    // Update all content data remaining
                    if (!isNewChat)
                    {
                        this.content.to = response.data.body[this.prefix].to;
                        this.content.total = response.data.body[this.prefix].total;
                    }

                    resolve();

                    return;
                }

                // Replace all content data
                if (this.chat)
                {
                    this.content = {
                        current_page: response.data.body[this.prefix].current_page,
                        data: response.data.body[this.prefix].data.reverse(),
                        total: response.data.body[this.prefix].total,
                        to : response.data.body[this.prefix].to
                    };
                } else {
                    this.content = response.data.body[this.prefix];
                }

                resolve();

            }).catch((error) => {

                reject();

            }).finally(() =>{
                this.closeLoader();
            });
        });
    }
    // Sets the loader to loading state
    openLoader(){
        this.loading = true;
    }

    // Sets the loader to closed state
    closeLoader(){
        this.loading =  false;
    }
}

export default Data;
